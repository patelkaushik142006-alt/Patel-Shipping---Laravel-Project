@extends('layouts.app')

@section('title', 'Reports - Patel Shipping')

@section('content')

<div class="main reports-page">

    <h1>Reports</h1>
    <p class="subtitle">Shipping Management Reports</p>

    {{-- SUCCESS / ERROR MESSAGES --}}

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif


  
{{-- SUMMARY CARDS --}}

<div class="cards">

    <div class="card">
        <h3>Total Shipments</h3>
        <p>{{ $totalShipment }}</p>
    </div>

    <div class="card pending">
        <h3>Pending</h3>
        <p>{{ $pendingShipments }}</p>
    </div>

    <div class="card booked">
        <h3>Booked</h3>
        <p>{{ $bookedShipments }}</p>
    </div>

    <div class="card picked">
        <h3>Picked Up</h3>
        <p>{{ $pickedUpShipments }}</p>
    </div>

    <div class="card transit">
        <h3>In Transit</h3>
        <p>{{ $inTransitShipments }}</p>
    </div>

    <div class="card delivery">
        <h3>Out for Delivery</h3>
        <p>{{ $outForDeliveryShipments }}</p>
    </div>

    <div class="card delivered">
        <h3>Delivered</h3>
        <p>{{ $deliveredShipments }}</p>
    </div>

    <div class="card completed">
        <h3>Completed</h3>
        <p>{{ $completedShipments }}</p>
    </div>

    <div class="card cancelled">
        <h3>Cancelled</h3>
        <p>{{ $cancelledShipments }}</p>
    </div>

</div>

    {{-- GENERATE REPORT FORM --}}

    <div class="box form-box">

        <h2>🔍 Generate Report</h2>

        <form action="{{ route('reports.index') }}" method="GET">

            <div class="form-grid">

                {{-- REPORT TYPE --}}

                <div class="form-group">
                    <label>Report Type</label>

                    <select name="report_type" required>
                        <option value="">Select Report Type</option>

                        <option value="shipment"
                            {{ request('report_type') == 'shipment' ? 'selected' : '' }}>
                            Shipment Report
                        </option>

                        <option value="customer"
                            {{ request('report_type') == 'customer' ? 'selected' : '' }}>
                            Customer Report
                        </option>

                        <option value="delivery"
                            {{ request('report_type') == 'delivery' ? 'selected' : '' }}>
                            Delivery Report
                        </option>

                        <option value="revenue"
                            {{ request('report_type') == 'revenue' ? 'selected' : '' }}>
                            Revenue Report
                        </option>

                        <option value="payment"
                            {{ request('report_type') == 'payment' ? 'selected' : '' }}>
                            Payment Report
                        </option>

                        <option value="transport"
                            {{ request('report_type') == 'transport' ? 'selected' : '' }}>
                            Transport Report
                        </option>

                    </select>
                </div>


                {{-- FROM DATE --}}

                <div class="form-group">
                    <label>From Date</label>

                    <input type="date"
                        name="from_date"
                        value="{{ request('from_date') }}">
                </div>


                {{-- TO DATE --}}

                <div class="form-group">
                    <label>To Date</label>

                    <input type="date"
                        name="to_date"
                        value="{{ request('to_date') }}">
                </div>


                {{-- CUSTOMER --}}

                <div class="form-group">
                    <label>Customer Name</label>

                    <select name="customer_id">

                        <option value="">All Customers</option>

                        @foreach($customers as $customer)

                            <option value="{{ $customer->id }}"
                                {{ request('customer_id') == $customer->id ? 'selected' : '' }}>

                                {{ $customer->name }}

                            </option>

                        @endforeach

                    </select>
                </div>


                {{-- SHIPMENT STATUS --}}

                <div class="form-group">
                    <label>Shipment Status</label>

                    <select name="status">

                        <option value="">All Status</option>

                        @foreach([
                            'Pending',
                            'Booked',
                            'Picked Up',
                            'In Transit',
                            'Out for Delivery',
                            'Delivered',
                            'Cancelled',
                            'Completed'
                        ] as $status)

                            <option value="{{ $status }}"
                                {{ request('status') == $status ? 'selected' : '' }}>

                                {{ $status }}

                            </option>

                        @endforeach

                    </select>
                </div>


                {{-- PAYMENT STATUS --}}

                <div class="form-group">
                    <label>Payment Status</label>

                    <select name="payment_status">

                        <option value="">All Payments</option>

                        @foreach(['Paid', 'Unpaid', 'Partial'] as $payment)

                            <option value="{{ $payment }}"
                                {{ request('payment_status') == $payment ? 'selected' : '' }}>

                                {{ $payment }}

                            </option>

                        @endforeach

                    </select>
                </div>


                {{-- TRANSPORT MODE --}}

                <div class="form-group">
                    <label>Transport Mode</label>

                    <select name="transport_mode">

                        <option value="">All Transport</option>

                        @foreach(['Road', 'Sea', 'Air', 'Rail'] as $mode)

                            <option value="{{ $mode }}"
                                {{ request('transport_mode') == $mode ? 'selected' : '' }}>

                                {{ $mode }}

                            </option>

                        @endforeach

                    </select>
                </div>

            </div>


            {{-- BUTTONS --}}

            <div class="buttons">

                <button type="submit" class="btn btn-primary">
                    Generate Report
                </button>

                <a href="{{ route('reports.index') }}"
                    class="btn reset">
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- REPORT RESULTS --}}

    @if($reportType)

        <div class="box">

            <h2>📋 {{ ucfirst($reportType) }} Report Results</h2>


            {{-- REVENUE SUMMARY --}}

            @if($reportType == 'revenue')

                <div class="revenue-card">

                    <h3>Total Revenue</h3>

                    <h2>
                        ₹ {{ number_format($totalRevenue, 2) }}
                    </h2>

                    <small>Paid Shipments Only</small>

                </div>

            @endif


            {{-- DOWNLOAD BUTTONS --}}

            <div class="report-buttons">

                <a href="{{ route('reports.excel', request()->query()) }}"
                    class="btn download">
                    Download Excel (CSV)
                </a>

                <button type="button"
                    onclick="window.print()"
                    class="btn print">
                    Print / Save PDF
                </button>

            </div>


            <div class="table-box">

                <table>

                    {{-- CUSTOMER REPORT --}}

                    @if($reportType == 'customer')

                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Total Shipments</th>
                                <th>Total Charges</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($shipments as $shipment)

                                <tr>
                                    <td>{{ $shipment->name }}</td>
                                    <td>{{ $shipment->email }}</td>
                                    <td>{{ $shipment->phone }}</td>
                                    <td>{{ $shipment->total_shipments }}</td>

                                    <td>
                                        ₹ {{ number_format($shipment->total_charges, 2) }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">
                                        No Customer Records Found
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>


                    {{-- REVENUE REPORT --}}

                    @elseif($reportType == 'revenue')

                        <thead>
                            <tr>
                                <th>Shipment No</th>
                                <th>Customer</th>
                                <th>Shipment Date</th>
                                <th>Shipping Charges</th>
                                <th>Payment Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($shipments as $shipment)

                                <tr>
                                    <td>{{ $shipment->shipment_no }}</td>
                                    <td>{{ $shipment->customer_name ?? 'N/A' }}</td>
                                    <td>{{ $shipment->shipment_date }}</td>

                                    <td>
                                        ₹ {{ number_format($shipment->shipping_charges, 2) }}
                                    </td>

                                    <td>{{ $shipment->payment_status }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">No Revenue Records Found</td>
                                </tr>

                            @endforelse

                        </tbody>


                    {{-- PAYMENT REPORT --}}

                    @elseif($reportType == 'payment')

                        <thead>
                            <tr>
                                <th>Shipment No</th>
                                <th>Customer</th>
                                <th>Shipping Charges</th>
                                <th>Payment Status</th>
                                <th>Shipment Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($shipments as $shipment)

                                <tr>
                                    <td>{{ $shipment->shipment_no }}</td>
                                    <td>{{ $shipment->customer_name ?? 'N/A' }}</td>

                                    <td>
                                        ₹ {{ number_format($shipment->shipping_charges, 2) }}
                                    </td>

                                    <td>{{ $shipment->payment_status }}</td>
                                    <td>{{ $shipment->shipment_date }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">No Payment Records Found</td>
                                </tr>

                            @endforelse

                        </tbody>


                    {{-- DELIVERY REPORT --}}

                    @elseif($reportType == 'delivery')

                        <thead>
                            <tr>
                                <th>Shipment No</th>
                                <th>Customer</th>
                                <th>Destination</th>
                                <th>Expected Delivery</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($shipments as $shipment)

                                <tr>
                                    <td>{{ $shipment->shipment_no }}</td>
                                    <td>{{ $shipment->customer_name ?? 'N/A' }}</td>
                                    <td>{{ $shipment->destination }}</td>
                                    <td>{{ $shipment->expected_delivery }}</td>
                                    <td>{{ $shipment->status }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">No Delivery Records Found</td>
                                </tr>

                            @endforelse

                        </tbody>


                    {{-- TRANSPORT REPORT --}}

                    @elseif($reportType == 'transport')

                        <thead>
                            <tr>
                                <th>Shipment No</th>
                                <th>Customer</th>
                                <th>Transport Mode</th>
                                <th>Origin</th>
                                <th>Destination</th>
                                <th>Weight</th>
                                <th>Charges</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($shipments as $shipment)

                                <tr>
                                    <td>{{ $shipment->shipment_no }}</td>
                                    <td>{{ $shipment->customer_name ?? 'N/A' }}</td>
                                    <td>{{ $shipment->transport_mode }}</td>
                                    <td>{{ $shipment->origin }}</td>
                                    <td>{{ $shipment->destination }}</td>
                                    <td>{{ $shipment->weight }}</td>

                                    <td>
                                        ₹ {{ number_format($shipment->shipping_charges, 2) }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7">No Transport Records Found</td>
                                </tr>

                            @endforelse

                        </tbody>


                    {{-- SHIPMENT REPORT --}}

                    @else

                        <thead>
                            <tr>
                                <th>Shipment No</th>
                                <th>Customer</th>
                                <th>Origin</th>
                                <th>Destination</th>
                                <th>Transport Mode</th>
                                <th>Charges</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Shipment Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($shipments as $shipment)

                                <tr>
                                    <td>{{ $shipment->shipment_no }}</td>
                                    <td>{{ $shipment->customer_name ?? 'N/A' }}</td>
                                    <td>{{ $shipment->origin }}</td>
                                    <td>{{ $shipment->destination }}</td>
                                    <td>{{ $shipment->transport_mode }}</td>

                                    <td>
                                        ₹ {{ number_format($shipment->shipping_charges, 2) }}
                                    </td>

                                    <td>{{ $shipment->payment_status }}</td>
                                    <td>{{ $shipment->status }}</td>
                                    <td>{{ $shipment->shipment_date }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9">No Shipment Records Found</td>
                                </tr>

                            @endforelse

                        </tbody>

                    @endif

                </table>

            </div>

        </div>

    @endif

</div>


<style>

/* MAIN */

.reports-page {
    padding: 25px;
    color: #222;
}

.reports-page h1 {
    font-size: 32px;
    margin-bottom: 5px;
}

.subtitle {
    margin-bottom: 25px;
    color: #777;
}


/* SUMMARY CARDS */

.
/* SUMMARY CARDS */

.cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.card {
    background: #5b9dbb;
    color: white;
    padding: 25px;
    border-radius: 10px;
    border-left: 5px solid #8ce1f5;
    min-width: 0;
}

.card.pending {
    border-left-color: #ffc857;
}

.card.booked {
    border-left-color: #7cc8ff;
}

.card.picked {
    border-left-color: #a9c5ff;
}

.card.transit {
    border-left-color: #ffb86c;
}

.card.delivery {
    border-left-color: #c4a1ff;
}

.card.delivered {
    border-left-color: #7de0bd;
}

.card.completed {
    border-left-color: #a6d88b;
}

.card.cancelled {
    border-left-color: #ff8585;
}

.card h3 {
    font-size: 17px;
}

.card p {
    font-size: 28px;
    font-weight: bold;
    margin: 10px 0 0;
}

/* Responsive */

@media(max-width: 768px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .reports-page {
        padding: 12px;
    }
}

@media(max-width: 480px) {
    .cards {
        grid-template-columns: 1fr;
    }
}


.card {
    background: #5b9dbb;
    color: white;
    padding: 25px;
    border-radius: 10px;
    border-left: 5px solid #8ce1f5;
}

.card.pending {
    border-left-color: #ffc857;
}

.card.completed {
    border-left-color: #a6d88b;
}

.card h3 {
    font-size: 17px;
}

.card p {
    font-size: 28px;
    font-weight: bold;
    margin: 10px 0 0;
}


/* BOX */

.box {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.box h2 {
    margin-bottom: 20px;
}


/* FORM */

.form-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #0878d1;
}


/* BUTTONS */

.buttons,
.report-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 22px;
    margin-bottom: 20px;
}

.btn {
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    cursor: pointer;
    display: inline-block;
    font-size: 14px;
}

.btn-primary {
    background: #0878d1;
    color: white;
}

.reset {
    background: #0878d1;
    color: white;
}

.download {
    background: #198754;
    color: white;
}

.print {
    background: #0878d1;
    color: white;
}


/* REVENUE */

.revenue-card {
    background: #e3f4ff;
    padding: 20px;
    border-left: 5px solid #0878d1;
    border-radius: 8px;
    margin-bottom: 20px;
}

.revenue-card h2 {
    color: #0878d1;
    margin: 10px 0;
}


/* TABLE */

.table-box {
    width: 100%;
    overflow-x: auto;
}

.table-box table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.table-box th {
    background: #0878d1;
    color: white;
    padding: 13px;
    text-align: left;
}

.table-box td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.table-box tr:hover {
    background: #f2f8fc;
}


/* ALERTS */

.alert {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 5px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
}


/* RESPONSIVE */

@media(max-width: 768px) {

    .cards {
        grid-template-columns: 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .reports-page {
        padding: 12px;
    }
}


/* PRINT / PDF */

@media print {

    body * {
        visibility: hidden;
    }

    .reports-page,
    .reports-page * {
        visibility: visible;
    }

    .reports-page {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 0;
    }

    .form-box,
    .report-buttons,
    .buttons {
        display: none !important;
    }

    .box {
        box-shadow: none;
    }

    .table-box {
        overflow: visible;
    }

    .table-box table {
        min-width: 0;
        font-size: 10px;
    }

}

</style>

@endsection
