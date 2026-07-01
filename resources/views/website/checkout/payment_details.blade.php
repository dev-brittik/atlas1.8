<div class="table-responsive mt-5">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ get_phrase('Title') }}</th>
                <th scope="col" class="text-end">{{ get_phrase('Price') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payment_details['items'] as $item)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $item['title'] }}</td>
                    <td class="text-end">
                        @if ($item['discount'])
                            <del>{{ currency($item['price']) }}</del>
                            {{ currency($item['price'] - $item['discount']) }}
                        @else
                            {{ currency($item['price']) }}
                        @endif
                    </td>
                </tr>
            @endforeach

            <tr>
                <td></td>
                <td>{{ get_phrase('Total') }}</td>
                <td class="text-end">{{ currency($payment_details['total']) }}</td>
            </tr>

            @if ($payment_details['discount'])
                <tr>
                    <td></td>
                    <td>
                        {{ get_phrase('Discount') }}
                        @if ($payment_details['coupon'])
                            <small>({{ get_phrase('Coupon') }} : <b>{{ $payment_details['coupon'] }}</b>)</small>
                        @endif
                    </td>
                    <td class="text-end">- {{ currency($payment_details['discount']) }}</td>
                </tr>
            @endif

            @if ($payment_details['tax'])
                <tr>
                    <td></td>
                    <td>{{ get_phrase('Including Tax') }}</td>
                    <td class="text-end">+ {{ currency($payment_details['tax']) }}</td>
                </tr>
            @endif

            <tr>
                <td></td>
                <td>{{ get_phrase('Payable Amount') }}</td>
                <td class="text-end">{{ currency($payment_details['payable_amount']) }}</td>
            </tr>
        </tbody>
    </table>
</div>
