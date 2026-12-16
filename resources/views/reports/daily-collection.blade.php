<x-layouts.app title="Daily Collection Report">
    <h2>Daily Collection Report</h2>

    <form method="GET" action="{{ route('reports.daily-collection') }}">
        <label for="date">Select Date:</label>
        <input type="date" id="date" name="date" value="{{ $date }}" required>
        <button type="submit">Generate</button>
    </form>

    @if ($payments !== null)
        <h3>Collections for {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</h3>

        <table>
            <thead>
                <tr>
                    <th>TIME</th>
                    <th>DEBTOR NAME</th>
                    <th>AMOUNT</th>
                    <th>PAYMENT ALLOCATION</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    @php
                        $debtor = optional($payment->paidPaymentSchedules->first())
                            ->paymentSchedule->loan->debtor;
                        $debtorName = $debtor
                            ? strtoupper($debtor->fname . ' ' . $debtor->lname)
                            : '-';
                    @endphp
                    <tr>
                        <td>{{ $payment->paid_at->format('g:i A') }}</td>
                        <td>{{ $debtorName }}</td>
                        <td>{{ (float) $payment->amount }}</td>
                        <td>
                            @foreach ($payment->paidPaymentSchedules as $alloc)
                                {{ \Carbon\Carbon::parse($alloc->paymentSchedule->date)->format('M Y') }}
                                {{ (float) $alloc->amount }}
                                Bal: {{ (float) $alloc->paymentSchedule->balance }}<br>
                            @endforeach
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">No payments received on this date.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p><strong>Total Collection:</strong> {{ (float) $payments->sum('amount') }}</p>
    @endif
</x-layouts.app>
