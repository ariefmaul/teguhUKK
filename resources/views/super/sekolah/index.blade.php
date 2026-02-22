@extends('layouts.super')
@section('content')
    {{-- halaman managament sekolah --}}
    <div class="mb-4">
        <a href="{{ route('sekolah.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700
           text-white text-sm font-medium rounded-lg shadow
           focus:outline-none focus:ring-2 focus:ring-blue-500
           transition">
            Tambah Sekolah
        </a>
    </div>

    {{-- alert --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-600 text-white">
            {{ session('success') }}
        </div>
    @endif
    <div class="overflow-x-auto rounded-xl dark:border border-slate-700 dark:bg-slate-900 shadow">
        <table class="min-w-full text-sm text-left text-slate-300">

            <thead class="dark:bg-slate-800 text-xs uppercase tracking-wider dark:text-slate-400 text-black">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Kode Sekolah</th>
                    <th class="px-6 py-3">Nama Sekolah</th>
                    <th class="px-6 py-3">Alamat</th>
                    <th class="px-6 py-3">Website</th>
                    <th class="px-6 py-3">Status</th>

                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-700">
                @php

                    $no = 1;
                @endphp
                @foreach ($sekolah as $item)
                    <tr class="dark:hover:bg-slate-800 transition text-black dark:text-slate-400">
                        <td class="px-6 py-4 font-medium dark:text-white">
                            {{ $no++ }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->kode_sekolah }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->nama_sekolah }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->alamat_sekolah }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->website }}
                        </td>
                        <td class="px-6 py-4">
                            {{-- <span class="text-xs text-gray-500">{{ $item->is_active ? 'Aktif' : 'Tidak Aktif' }}</span><br> --}}
                            <label class="relative inline-flex items-center cursor-pointer toggle-label" data-id="{{ $item->id_sekolah }}">
                                <input type="checkbox" class="sr-only toggle-active" data-id="{{ $item->id_sekolah }}"
                                    {{ $item->is_active ? 'checked' : '' }}>
<div class="toggle-bg w-14 h-7 rounded-full transition-colors {{ $item->is_active == 1 ? 'bg-green-500' : 'bg-red-500' }}">                                </div>
                                <span class="toggle-circle absolute left-1 top-1 w-5 h-5 bg-white rounded-full shadow-md transform transition-transform {{ $item->is_active ? 'translate-x-7' : '' }}"></span>
                                <span class="toggle-text-off absolute left-4 top-1 text-white font-bold text-xs pointer-events-none {{ $item->is_active ? 'hidden' : '' }}">OFF</span>
                                <span class="toggle-text-on absolute left-4 top-1 text-white font-bold text-xs pointer-events-none {{ $item->is_active ? '' : 'hidden' }}">ON</span>
                            </label>
                        </td>


                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('sekolah.edit', $item->id_sekolah) }}"
                                class="inline-flex items-center px-3 py-1 bg-yellow-500 hover:bg-yellow-600
                       text-white text-xs font-medium rounded-lg transition">
                                Edit
                            </a>

                            <form action="{{ route('sekolah.destroy', $item->id_sekolah) }}" method="POST"
                                class="inline-block"
                                id="delete-form-{{ $item->id_sekolah }}" onclick="event.preventDefault(); confirmDelete3('{{ $item->id_sekolah }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700
                                text-white text-xs font-medium rounded-lg transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
@section('scripts')
    <script>
        function confirmDelete3(id) {
        const theme = getSwalTheme();

        Swal.fire({
            title: 'Yakin mau hapus?',
            text: "Data yang dihapus nggak bisa balik lagi lho!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            // Ambil warna dari theme yang sedang aktif
            background: theme.background,
            color: theme.color,
            confirmButtonColor: theme.confirmButtonColor,
            cancelButtonColor: theme.cancelButtonColor,
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
    document.querySelectorAll('.toggle-active').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const id = this.dataset.id;
            const isActive = this.checked ? 1 : 0;
            const label = this.parentElement;
            const toggleBg = label.querySelector('.toggle-bg');
            const toggleCircle = label.querySelector('.toggle-circle');
            const textOff = label.querySelector('.toggle-text-off');
            const textOn = label.querySelector('.toggle-text-on');
            const originalChecked = this.checked;

            // Disable checkbox during request
            this.disabled = true;
            toggleBg.style.opacity = '0.5';

            // Update UI immediately
            updateToggleUI(this.checked, toggleBg, toggleCircle, textOff, textOn);

            fetch('/sekolah/' + id + '/toggle-active', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ is_active: isActive })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    // Success, keep the state
                    // alert('Status berhasil diperbarui!');
                } else {
                    alert('Gagal update status: ' + (data.message || 'Unknown error'));
                    this.checked = !originalChecked; // rollback
                    updateToggleUI(this.checked, toggleBg, toggleCircle, textOff, textOn); // rollback UI
                }
            })
            .catch(err => {
                alert('Error update status: ' + err.message);
                this.checked = !originalChecked; // rollback
                updateToggleUI(this.checked, toggleBg, toggleCircle, textOff, textOn); // rollback UI
            })
            .finally(() => {
                // Re-enable checkbox
                this.disabled = false;
                toggleBg.style.opacity = '1';
            });
        });
    });

    function updateToggleUI(isChecked, toggleBg, toggleCircle, textOff, textOn) {
        if (isChecked) {
            toggleBg.classList.remove('bg-red-500');
            toggleBg.classList.add('bg-green-500');
            toggleCircle.classList.add('translate-x-7');
            textOff.classList.add('hidden');
            textOn.classList.remove('hidden');
        } else {
            toggleBg.classList.remove('bg-green-500');
            toggleBg.classList.add('bg-red-500');
            toggleCircle.classList.remove('translate-x-7');
            textOff.classList.remove('hidden');
            textOn.classList.add('hidden');
        }
    }
</script>
@endsection
