<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>ZUS Coffee System Report</title>

    <style>

        @page {
            margin: 30px 35px 45px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #00205B;
            line-height: 1.6;
        }

        /* REPORT HEADER */

        .report-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .report-header td {
            border: none;
            padding: 10px 0;
            vertical-align: middle;
        }

        .logo {
            width: 90px;
        }

        .brand-name {
            font-size: 23px;
            font-weight: bold;
            color: #00205B;
            margin-bottom: 3px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #68717C;
        }

        .document-label {
            font-size: 9px;
            color: #68717C;
            text-align: right;
            letter-spacing: 1px;
        }

        /* REPORT BANNER */

        .report-banner {
            background: #00205B;
            color: #F8F7F2;
            padding: 25px;
            margin-bottom: 20px;
        }

        .eyebrow {
            font-size: 8px;
            letter-spacing: 2px;
            color: #D5DDEB;
            margin-bottom: 10px;
        }

        .report-banner h1 {
            font-size: 24px;
            margin: 0 0 10px;
            line-height: 1.3;
        }

        .report-banner p {
            color: #D5DDEB;
            font-size: 10px;
            margin: 0;
        }

        /* REPORT METADATA */

        .report-info {
            width: 100%;
            border-collapse: collapse;
            background: #F8F7F2;
            margin-bottom: 20px;
        }

        .report-info td {
            width: 50%;
            padding: 14px;
            border: 1px solid #DADDDC;
        }

        .info-label {
            font-size: 8px;
            color: #68717C;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 11px;
            font-weight: bold;
            color: #00205B;
        }

        /* SECTION HEADINGS */

        .section-heading {
            font-size: 15px;
            color: #00205B;
            border-bottom: 2px solid #00205B;
            padding-bottom: 8px;
            margin-top: 25px;
            margin-bottom: 12px;
            page-break-after: avoid;
        }

        .section-number {
            color: #68717C;
            font-size: 9px;
            margin-right: 8px;
        }

        /* KPI CARDS */

        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .kpi-table td {
            width: 50%;
            padding: 17px;
            border: 1px solid #DADDDC;
            background: #F8F7F2;
            vertical-align: top;
        }

        .kpi-table td.primary-kpi {
            background: #00205B;
            color: #FFFFFF;
        }

        .kpi-label {
            font-size: 9px;
            color: #68717C;
            margin-bottom: 8px;
        }

        .kpi-value {
            font-size: 22px;
            font-weight: bold;
            color: #00205B;
        }

        .primary-kpi .kpi-label {
            color: #D5DDEB;
        }

        .primary-kpi .kpi-value {
            color: #FFFFFF;
        }

        /* DATA TABLES */

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .data-table th {
            background: #00205B;
            color: #FFFFFF;
            font-size: 9px;
            font-weight: bold;
            text-align: left;
            padding: 10px;
            border: 1px solid #00205B;
        }

        .data-table td {
            padding: 10px;
            border: 1px solid #DADDDC;
            font-size: 9px;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        .data-table tbody tr:nth-child(even) {
            background: #F8F7F2;
        }

        .summary-table td:first-child {
            width: 70%;
            font-weight: bold;
        }

        .summary-table td:last-child {
            text-align: right;
            font-weight: bold;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .amount {
            font-weight: bold;
            color: #00205B;
        }

        .points {
            color: #28734A;
            font-weight: bold;
        }

        .pending {
            color: #926300;
            font-weight: bold;
        }

        .resolved {
            color: #28734A;
            font-weight: bold;
        }

        .empty-state {
            text-align: center;
            color: #68717C;
            padding: 20px !important;
        }

        /* MAINTENANCE PERFORMANCE */

        .performance-box {
            background: #E9EEF5;
            border-left: 4px solid #00205B;
            padding: 15px;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        .performance-label {
            font-size: 9px;
            color: #68717C;
        }

        .performance-value {
            font-size: 22px;
            font-weight: bold;
            color: #00205B;
            margin: 5px 0;
        }

        .performance-description {
            font-size: 9px;
            color: #68717C;
        }

        /* REPORT NOTES */

        .report-note {
            background: #F8F7F2;
            border: 1px solid #DADDDC;
            padding: 15px;
            margin-top: 20px;
            font-size: 9px;
            color: #68717C;
        }

        .report-note strong {
            color: #00205B;
        }

        /* PAGINATION */

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        .page-break {
            page-break-before: always;
        }

        /* FOOTER */

        .footer {
            position: fixed;
            bottom: -25px;
            left: 0;
            right: 0;
            border-top: 1px solid #DADDDC;
            padding-top: 8px;
            font-size: 8px;
            color: #68717C;
            text-align: center;
        }

        .disclaimer {
            text-align: center;
            color: #68717C;
            font-size: 8px;
            margin-top: 25px;
        }

    </style>

</head>

<body>

@php

    $resolutionRate = $totalMaintenance > 0
        ? round(($resolvedMaintenance / $totalMaintenance) * 100, 1)
        : 0;

    $logoPath = public_path('images/zus-logo.png');

    $logoData = is_readable($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;

@endphp

<!-- FOOTER -->

<div class="footer">

    ZUS Coffee Integrated Management System
    | Academic Prototype
    | Generated {{ now()->format('d M Y') }}

</div>

<!-- REPORT HEADER -->

<table class="report-header">

    <tr>

        <td style="width: 18%;">

            @if($logoData)

                <img src="{{ $logoData }}"
                     class="logo"
                     alt="ZUS Coffee Logo">

            @endif

        </td>

        <td style="width: 57%;">

            <div class="brand-name">
                ZUS COFFEE
            </div>

            <div class="brand-subtitle">
                Integrated Management System
            </div>

        </td>

        <td style="width: 25%;">

            <div class="document-label">
                ADMINISTRATOR REPORT
            </div>

            <div class="document-label">
                BUSINESS ANALYTICS
            </div>

        </td>

    </tr>

</table>

<!-- REPORT BANNER -->

<div class="report-banner">

    <div class="eyebrow">
        BUSINESS PERFORMANCE AND OUTLET OPERATIONS
    </div>

    <h1>Reports &amp; Analytics</h1>

    <p>
        An integrated overview of sales performance,
        customer engagement and maintenance operations.
    </p>

</div>

<!-- REPORT INFORMATION -->

<table class="report-info">

    <tr>

        <td>

            <div class="info-label">
                Reporting Period
            </div>

            <div class="info-value">

                {{ $startDate ?: 'All dates' }}

                to

                {{ $endDate ?: 'All dates' }}

            </div>

        </td>

        <td>

            <div class="info-label">
                Date Generated
            </div>

            <div class="info-value">

                {{ now()->format('d M Y, h:i A') }}

            </div>

        </td>

    </tr>

    <tr>

        <td>

            <div class="info-label">
                Generated By
            </div>

            <div class="info-value">

                {{ auth()->user()?->name ?? 'Administrator' }}

            </div>

        </td>

        <td>

            <div class="info-label">
                Report Type
            </div>

            <div class="info-value">
                Integrated System Performance
            </div>

        </td>

    </tr>

</table>

<!-- SALES OVERVIEW -->

<h2 class="section-heading">

    <span class="section-number">01</span>

    Sales Overview

</h2>

<table class="kpi-table">

    <tr>

        <td class="primary-kpi">

            <div class="kpi-label">
                Total Sales
            </div>

            <div class="kpi-value">

                RM {{ number_format($totalSales, 2) }}

            </div>

        </td>

        <td>

            <div class="kpi-label">
                Total Transactions
            </div>

            <div class="kpi-value">

                {{ number_format($totalTransactions) }}

            </div>

        </td>

    </tr>

    <tr>

        <td>

            <div class="kpi-label">
                Points Awarded
            </div>

            <div class="kpi-value">

                {{ number_format($totalPointsAwarded) }}

            </div>

        </td>

        <td>

            <div class="kpi-label">
                Total Customers
            </div>

            <div class="kpi-value">

                {{ number_format($totalCustomers) }}

            </div>

        </td>

    </tr>

</table>

<!-- GAMIFICATION OVERVIEW -->

<h2 class="section-heading">

    <span class="section-number">02</span>

    Gamification Overview

</h2>

<table class="data-table summary-table">

    <thead>

        <tr>

            <th>Performance Indicator</th>

            <th class="text-right">Total</th>

        </tr>

    </thead>

    <tbody>

        <tr>

            <td>Available Challenges</td>

            <td>{{ number_format($totalChallenges) }}</td>

        </tr>

        <tr>

            <td>Completed Challenges</td>

            <td>{{ number_format($completedChallenges) }}</td>

        </tr>

        <tr>

            <td>Total Reward Redemptions</td>

            <td>{{ number_format($totalRedemptions) }}</td>

        </tr>

    </tbody>

</table>

<!-- SECOND PAGE -->

<div class="page-break"></div>

<!-- MAINTENANCE OVERVIEW -->

<h2 class="section-heading">

    <span class="section-number">03</span>

    Maintenance Overview

</h2>

<table class="data-table summary-table">

    <thead>

        <tr>

            <th>Maintenance Indicator</th>

            <th class="text-right">Total</th>

        </tr>

    </thead>

    <tbody>

        <tr>

            <td>Total Maintenance Requests</td>

            <td>{{ number_format($totalMaintenance) }}</td>

        </tr>

        <tr>

            <td>Pending Requests</td>

            <td class="pending">

                {{ number_format($pendingMaintenance) }}

            </td>

        </tr>

        <tr>

            <td>Resolved Requests</td>

            <td class="resolved">

                {{ number_format($resolvedMaintenance) }}

            </td>

        </tr>

    </tbody>

</table>

<div class="performance-box">

    <div class="performance-label">
        MAINTENANCE RESOLUTION RATE
    </div>

    <div class="performance-value">

        @if($totalMaintenance > 0)

            {{ number_format($resolutionRate, 1) }}%

        @else

            N/A

        @endif

    </div>

    <div class="performance-description">

        @if($totalMaintenance > 0)

            {{ number_format($resolvedMaintenance) }}
            out of
            {{ number_format($totalMaintenance) }}
            maintenance requests have been resolved.

        @else

            No maintenance requests are available
            to calculate the resolution rate.

        @endif

    </div>

</div>

<!-- MONTHLY SALES SUMMARY -->

<h2 class="section-heading">

    <span class="section-number">04</span>

    Monthly Sales Summary

</h2>

<table class="data-table">

    <thead>

        <tr>

            <th style="width: 20%;">Year</th>

            <th style="width: 45%;">Month</th>

            <th class="text-right">Total Sales (RM)</th>

        </tr>

    </thead>

    <tbody>

        @forelse($monthlySales as $sale)

            <tr>

                <td>{{ $sale->year }}</td>

                <td>

                    {{ \Carbon\Carbon::createFromDate(
                        (int) $sale->year,
                        (int) $sale->month,
                        1
                    )->format('F') }}

                </td>

                <td class="text-right amount">

                    {{ number_format($sale->total, 2) }}

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="3" class="empty-state">

                    No sales records found.

                </td>

            </tr>

        @endforelse

    </tbody>

</table>

<!-- THIRD PAGE -->

<div class="page-break"></div>

<!-- RECENT TRANSACTIONS -->

<h2 class="section-heading">

    <span class="section-number">05</span>

    Recent Transactions

</h2>

<table class="data-table">

    <thead>

        <tr>

            <th style="width: 24%;">
                Transaction Number
            </th>

            <th style="width: 19%;">
                Customer
            </th>

            <th style="width: 29%;">
                Outlet
            </th>

            <th class="text-right" style="width: 16%;">
                Total (RM)
            </th>

            <th class="text-center" style="width: 12%;">
                Points
            </th>

        </tr>

    </thead>

    <tbody>

        @forelse($recentTransactions as $transaction)

            <tr>

                <td>

                    {{ $transaction->transaction_number }}

                </td>

                <td>

                    {{ $transaction->user->name ?? 'N/A' }}

                </td>

                <td>

                    {{ $transaction->outlet->outlet_name ?? 'N/A' }}

                </td>

                <td class="text-right amount">

                    {{ number_format($transaction->total_amount, 2) }}

                </td>

                <td class="text-center points">

                    {{ number_format($transaction->points_earned) }}

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="5" class="empty-state">

                    No transactions found.

                </td>

            </tr>

        @endforelse

    </tbody>

</table>

<!-- REPORT NOTES -->

<div class="report-note">

    <strong>About This Report</strong>

    <p>

        This report presents information retrieved from
        the ZUS Coffee Integrated Management System database,
        including sales transactions, customer engagement
        activities and outlet maintenance records.

    </p>

    <p>

        Sales and maintenance indicators reflect the applicable
        reporting period. Customer and gamification totals
        represent overall system records.

    </p>

    <p style="margin-bottom: 0;">

        The recent transactions table displays the records
        supplied by the system's reporting module and is not
        necessarily a complete transaction listing.

    </p>

</div>

<div class="disclaimer">

    <strong>ZUS Coffee Integrated Management System</strong>

    <br>

    Academic prototype developed for educational purposes.

    <br>

    Not officially affiliated with ZUS Coffee.

    <br>

    End of Report

</div>

</body>

</html>
