<div class="table-wrap" style="border:0">
    <table>
        <thead><tr><th>{{ __('admin.orders.reference') }}</th><th>{{ __('admin.orders.customer') }}</th><th>{{ __('admin.orders.vehicle') }}</th><th>{{ __('admin.orders.need') }}</th><th>{{ __('admin.orders.city') }}</th><th>{{ __('admin.orders.price') }}</th><th>{{ __('admin.orders.status') }}</th><th>{{ __('admin.orders.date') }}</th><th></th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td><b>{{ $order->reference }}</b>@if ($order->emergency) <span title="{{ __('admin.dashboard.flag_emergency') }}" style="color:var(--red)"><i class="fas fa-bolt" aria-hidden="true"></i></span>@endif</td>
                <td>{{ $order->customer_name }}<div class="muted" style="font-size:.8rem">{{ $order->customer_phone }}</div></td>
                <td>{{ $order->brand_model }}<div class="muted" style="font-size:.8rem">{{ $order->plate }}</div></td>
                <td>{{ $order->label('need') }}</td>
                <td>{{ $order->city }}</td>
                <td><b>{{ \App\Support\Money::fcfa($order->estimated_price) }}</b></td>
                <td><span class="status status-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                <td class="muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="actions"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-light btn-sm">{{ __('admin.orders.open') }}</a><a href="{{ route('admin.orders.pdf', $order) }}" class="btn btn-light btn-sm">{{ __('admin.orders.pdf') }}</a></td>
            </tr>
        @empty
            <x-empty-row cols="9" icon="clipboard-list" :title="__('admin.empty.orders')" :text="__('admin.empty.orders_text')" />
        @endforelse
        </tbody>
    </table>
</div>
