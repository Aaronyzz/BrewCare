<x-layouts.app :title="$customer->exists ? 'Ubah pelanggan' : 'Tambah pelanggan'">
    <x-card class="max-w-3xl">
        <form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" class="grid sm:grid-cols-2 gap-5">
            @csrf @if ($customer->exists) @method('PUT') @endif
            <x-field label="Nama usaha" name="name" :value="$customer->name" required />
            <x-field label="Nama kontak" name="contact_name" :value="$customer->contact_name" />
            <x-field label="Telepon" name="phone" :value="$customer->phone" />
            <x-field label="Email" name="email" type="email" :value="$customer->email" />
            <x-field label="Area" name="area" :value="$customer->area" hint="Misalnya: Nagoya, Batam Centre" />
            <x-field label="Alamat" name="address" :value="$customer->address" />
            <div class="sm:col-span-2 flex gap-3">
                <button class="btn-primary">Simpan</button>
                <a href="{{ url()->previous() }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
</x-layouts.app>
