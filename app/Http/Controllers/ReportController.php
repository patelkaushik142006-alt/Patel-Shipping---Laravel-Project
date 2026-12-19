<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Show Reports Page
    public function index(Request $request)
    {
        // Summary Query
        $summaryQuery = DB::table('shipments');

        // Customer Filter for Summary
        if ($request->filled('customer_id')) {
            $summaryQuery->where(
                'customer_id',
                $request->customer_id
            );
        }

        // Date Filter for Summary
        if ($request->filled('from_date')) {
            $summaryQuery->whereDate(
                'shipment_date',
                '>=',
                $request->from_date
            );
        }

        if ($request->filled('to_date')) {
            $summaryQuery->whereDate(
                'shipment_date',
                '<=',
                $request->to_date
            );
        }

        // Total Shipments
        $totalShipment = (clone $summaryQuery)->count();

        // Status Count (case-insensitive)
        $countStatus = function ($status) use ($summaryQuery) {
            return (clone $summaryQuery)
                ->whereRaw(
                    'LOWER(TRIM(status)) = ?',
                    [strtolower($status)]
                )
                ->count();
        };

        // All Status Cards
        $pendingShipments = $countStatus('Pending');

        $bookedShipments = $countStatus('Booked');

        $pickedUpShipments = $countStatus('Picked Up');

        $inTransitShipments = $countStatus('In Transit');

        $outForDeliveryShipments = $countStatus('Out for Delivery');

        $deliveredShipments = $countStatus('Delivered');

        $completedShipments = $countStatus('Completed');

        $cancelledShipments = $countStatus('Cancelled');


        // Customers
        $customers = DB::table('customers')
            ->orderBy('name')
            ->get();


        // Report Types
        $reportTypes = [
            'shipment',
            'customer',
            'delivery',
            'revenue',
            'payment',
            'transport'
        ];

        $reportType = $request->input('report_type');

        $shipments = collect();

        $totalRevenue = 0;


        // Generate Report
        if ($reportType && in_array($reportType, $reportTypes)) {

            $shipments = $this->getReportData(
                $request,
                $reportType
            );

            if ($reportType == 'revenue') {
                $totalRevenue = $shipments->sum('shipping_charges');
            }
        }


        return view('reports', compact(
            'shipments',
            'customers',
            'reportType',
            'totalShipment',
            'pendingShipments',
            'bookedShipments',
            'pickedUpShipments',
            'inTransitShipments',
            'outForDeliveryShipments',
            'deliveredShipments',
            'completedShipments',
            'cancelledShipments',
            'totalRevenue'
        ));
    }


    // Get Report Data
    private function getReportData(Request $request, $reportType)
    {
        // CUSTOMER REPORT
        if ($reportType == 'customer') {

            $query = DB::table('customers')
                ->leftJoin(
                    'shipments',
                    'customers.id',
                    '=',
                    'shipments.customer_id'
                )
                ->select(
                    'customers.id',
                    'customers.name',
                    'customers.email',
                    'customers.phone',
                    DB::raw('COUNT(shipments.id) as total_shipments'),
                    DB::raw('COALESCE(SUM(shipments.shipping_charges), 0) as total_charges')
                );

            if ($request->filled('from_date')) {
                $query->where(function ($q) use ($request) {
                    $q->whereDate('shipments.shipment_date', '>=', $request->from_date)
                      ->orWhereNull('shipments.id');
                });
            }

            if ($request->filled('to_date')) {
                $query->where(function ($q) use ($request) {
                    $q->whereDate('shipments.shipment_date', '<=', $request->to_date)
                      ->orWhereNull('shipments.id');
                });
            }

            if ($request->filled('customer_id')) {
                $query->where('customers.id', $request->customer_id);
            }

            return $query
                ->groupBy(
                    'customers.id',
                    'customers.name',
                    'customers.email',
                    'customers.phone'
                )
                ->orderBy('customers.name')
                ->get();
        }


        // OTHER REPORTS
        $query = DB::table('shipments')
            ->leftJoin(
                'customers',
                'shipments.customer_id',
                '=',
                'customers.id'
            )
            ->select(
                'shipments.*',
                'customers.name as customer_name'
            );


        // DATE FILTER
        if ($request->filled('from_date')) {
            $query->whereDate(
                'shipments.shipment_date',
                '>=',
                $request->from_date
            );
        }

        if ($request->filled('to_date')) {
            $query->whereDate(
                'shipments.shipment_date',
                '<=',
                $request->to_date
            );
        }


        // CUSTOMER FILTER
        if ($request->filled('customer_id')) {
            $query->where(
                'shipments.customer_id',
                $request->customer_id
            );
        }


        // SHIPMENT REPORT
        if ($reportType == 'shipment') {

            if ($request->filled('status')) {
                $query->where(
                    'shipments.status',
                    $request->status
                );
            }

            if ($request->filled('payment_status')) {
                $query->where(
                    'shipments.payment_status',
                    $request->payment_status
                );
            }

            if ($request->filled('transport_mode')) {
                $query->where(
                    'shipments.transport_mode',
                    $request->transport_mode
                );
            }
        }


        // DELIVERY REPORT
        elseif ($reportType == 'delivery') {

            $query->whereIn('shipments.status', [
                'Delivered',
                'Completed'
            ]);
        }


        // REVENUE REPORT
        elseif ($reportType == 'revenue') {

            $query->where(
                'shipments.payment_status',
                'Paid'
            );
        }


        // PAYMENT REPORT
        elseif ($reportType == 'payment') {

            if ($request->filled('payment_status')) {
                $query->where(
                    'shipments.payment_status',
                    $request->payment_status
                );
            }
        }


        // TRANSPORT REPORT
        elseif ($reportType == 'transport') {

            if ($request->filled('transport_mode')) {
                $query->where(
                    'shipments.transport_mode',
                    $request->transport_mode
                );
            }
        }


        return $query
            ->orderByDesc('shipments.id')
            ->get();
    }


    // Download Excel / CSV
    public function exportExcel(Request $request)
    {
        $reportTypes = [
            'shipment',
            'customer',
            'delivery',
            'revenue',
            'payment',
            'transport'
        ];

        $reportType = $request->input('report_type');

        if (!in_array($reportType, $reportTypes)) {
            return back()->withErrors([
                'report_type' => 'Please select a valid report type.'
            ]);
        }

        $data = $this->getReportData($request, $reportType);

        $filename = $reportType . '_report_' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data, $reportType) {

            $file = fopen('php://output', 'w');

            // UTF-8 BOM
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            if ($reportType == 'customer') {

                fputcsv($file, [
                    'Customer Name',
                    'Email',
                    'Phone',
                    'Total Shipments',
                    'Total Charges'
                ]);

                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->name,
                        $row->email,
                        $row->phone,
                        $row->total_shipments,
                        $row->total_charges
                    ]);
                }

            } else {

                fputcsv($file, [
                    'Shipment No',
                    'Customer Name',
                    'Origin',
                    'Destination',
                    'Transport Mode',
                    'Quantity',
                    'Weight',
                    'Shipping Charges',
                    'Payment Status',
                    'Shipment Status',
                    'Shipment Date',
                    'Expected Delivery'
                ]);

                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->shipment_no,
                        $row->customer_name,
                        $row->origin,
                        $row->destination,
                        $row->transport_mode,
                        $row->quantity,
                        $row->weight,
                        $row->shipping_charges,
                        $row->payment_status,
                        $row->status,
                        $row->shipment_date,
                        $row->expected_delivery
                    ]);
                }
            }

            fclose($file);

        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8'
        ]);
    }
}
