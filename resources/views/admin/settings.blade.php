{{-- Cài đặt website --}}
<x-dashboard-layout area="admin" title="Cài đặt website" subtitle="Thông tin hiển thị ở đầu trang, chân trang, email và báo cáo">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
        @csrf @method('PUT')
        @foreach ($groups as $group => $fields)
            <section class="card p-6">
                <h2 class="mb-5 text-lg font-semibold">{{ $group }}</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($fields as $key => [$label, $rules, , $hint])
                        @php $required = in_array('required', $rules, true); @endphp
                        @if ($key === 'site_description' || $key === 'contact_address')
                            <x-textarea :name="$key" :label="$label.($required ? ' *' : '')" :value="$values[$key] ?? ''" rows="2" :hint="$hint" class="sm:col-span-2" />
                        @else
                            <x-input :name="$key" :label="$label.($required ? ' *' : '')" :value="$values[$key] ?? ''" :hint="$hint"
                                     :type="str_ends_with($key, '_url') ? 'url' : ($key === 'contact_email' ? 'email' : ($key === 'instructor_revenue_share' ? 'number' : 'text'))" />
                        @endif
                    @endforeach
                </div>
            </section>
        @endforeach
        <div class="flex justify-end">
            <x-button icon="check" size="lg">Lưu cài đặt</x-button>
        </div>
    </form>
</x-dashboard-layout>
