{{-- resources/views/components/data-table-actions.blade.php --}}
<div class="bg-white rounded-3 border overflow-hidden" style="border-color:#E5E7EB;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                <tr>
                    @foreach($headers as $header)
                        <th class="px-4 py-3 text-muted" style="font-size:14px;">
                            {{ $header }}
                        </th>
                    @endforeach
                    <th class="px-4 py-3 text-center text-muted" style="font-size:14px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($rows as $row)
                    <tr style="border-bottom:1px solid #E5E7EB;">
                        @foreach($row['columns'] as $cell)
                            <td class="px-4 py-3" style="font-size:14px; color:#4B5563;">
                                {{ $cell }}
                            </td>
                        @endforeach

                        <td class="text-center">
                            <a href="{{ route($editRoute, $row['id']) }}"
                               class="btn btn-sm"
                               style="color:#4B6BFB; background:#EEF2FF; border-radius:8px;">
                                ✏️ Edit
                            </a>

                            <form action="{{ route($deleteRoute, $row['id']) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm"
                                        onclick="return confirm('Hapus data ini?')"
                                        style="color:#DC2626; background:#FEE2E2; border-radius:8px;">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
