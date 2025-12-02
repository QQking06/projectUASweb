{{-- resources/views/components/data-table.blade.php --}}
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
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                    <tr style="border-bottom:1px solid #E5E7EB;">
                        @foreach($row as $cell)
                            <td class="px-4 py-3" style="color:#4B5563; font-size:14px;">
                                {{ $cell }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
