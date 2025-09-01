@foreach ($results as $key => $result)
<tr data-contact-type="{{ $result->contact_type }}">
    <td><input type="checkbox" /></td>
    <td class="col-srno">{{ $key + 1 }}</td>
    <td class="col-name">
        <a href="{{ route('contact_view', $result->id) }}" class="tablea">
            {{ $result->first_name . ' ' . $result->last_name }}
        </a>
    </td>
    <td class="col-contact">{{ $result->mobile_no ?? '-' }}</td>
    <td class="col-whatsapp">{{ $result->whatsapp_no ?? '-' }}</td>
    <td class="col-gstin">{{ $result->gstin }}</td>
    <td class="col-createdby">{{ $result->company_name }}</td>
    <td class="col-mobilestatus">{{ $result->mobilenostatus == 1 ? 'Verified' : 'Pending' }}</td>
    <td class="col-status">
        <span class="{{ $result->status == 1 ? 'badge-active active' : 'badge-inactive inactive' }}">
            {{ $result->status == 1 ? 'ACTIVE' : 'DEACTIVE' }}
        </span>
    </td>
    <td class="col-actions">
        @if($result->status == 1)
        <div class="dropdown">
            <a class="btn btn-sm btn-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-three-dots"></i>
            </a>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item text-dark" href="{{ route('contacts_edit', $result->id) }}">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </li>
                <li>
                    <button type="submit" class="dropdown-item text-dark" id="{{ $result->id }}" onclick="contacts_delete(this.id)">
                        <i class="fa fa-trash"></i> Delete
                    </button>
                </li>
                <li>
                    <button type="submit" class="dropdown-item text-dark" id="{{ $result->id }}" onclick="contacts_deactivate(this.id)">
                        <i class="fa fa-ban"></i> Deactivate
                    </button>
                </li>
            </ul>
        </div>
        @else
         <button type="submit" class="dropdown-item text-success" id="{{ $result->id }}" onclick="contacts_active(this.id)"><i class="fa fa-check-circle"></i> </button>
        @endif
    </td>
</tr>
@endforeach
