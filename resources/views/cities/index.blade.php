@extends('layouts.app')

@section('main')
    <div class="dashboard__card bg__white padding-20 radius-10">
        <h5 class="dashboard__card__header__title">Cities</h5>
        <div class="dashboard__card__inner border_top_1">
            <div class="dashboard__inventory__table custom_table">
                <div id="message" class="mb-3"></div>

                <button type="button" class="mb-4 status_btn completed" data-bs-toggle="modal" data-bs-target="#cityModal"
                    style="border: none">
                    Create City
                </button>

                <table id="cityTable">
                    <thead>
                        <tr>
                            <th>COUNTRY</th>
                            <th>STATE</th>
                            <th>CITY</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

            </div>
        </div>
    </div>

    <!-- City Modal -->
    <div class="modal fade" id="cityModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="cityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="cityModalLabel">Manage City</h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="cityForm" action="{{ route('cities.store') }}" method="POST">
                        @csrf
                        <input type="hidden" id="city_id" name="city_id">
                        <div class="mb-3">
                            <label for="city_state_id" class="form-label">State</label>
                            <select id="city_state_id" name="state_id" class="form-control">
                                <option value="">Select State</option>
                                @foreach (\App\Models\State::with('country')->get() as $st)
                                    <option value="{{ $st->id }}">{{ $st->country->name ?? 'N/A' }} —
                                        {{ $st->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="city_state_id_err"></div>
                        </div>
                        <div class="mb-3">
                            <label for="city_name" class="form-label">City Name</label>
                            <input type="text" class="form-control" id="city_name" name="name">
                            <div class="invalid-feedback" id="city_name_err"></div>
                        </div>
                        <button type="submit" class="btn status_btn completed">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>

$(document).ready(function() {

    // ==============================
    // Escape HTML to prevent XSS
    // Converts &, ", ', <, > into safe entities
    // ==============================
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    // ==============================
    // Load all cities and render table rows
    // Calls /cities endpoint and populates city table
    // ==============================
    function loadCities() {
        $.get('/cities').done(function(res) {
            if (!res.success) return;
            const $tb = $('#cityTable tbody');
            $tb.empty(); // clear old rows

            // Loop through cities and append rows
            res.data.forEach(city => {
                const countryName = city.state && city.state.country ? city.state.country.name : 'N/A';
                const stateName = city.state ? city.state.name : 'N/A';

                $tb.append(`
                  <tr data-id="${city.id}">
                    <td>${escapeHtml(countryName)}</td>
                    <td>${escapeHtml(stateName)}</td>
                    <td>${escapeHtml(city.name)}</td>
                    <td>
                      <div class="action__icon d-flex justify-content-end">
                          <div class="action__icon__item">
                              <div class="btn-group">
                                  <a href="javascript:void(0)" class="icon" data-bs-toggle="dropdown">
                                      <i class="material-symbols-outlined">more_vert</i>
                                  </a>
                                  <ul class="dropdown-menu">
                                      <li class="single-item">
                                          <a class="dropdown-item edit-city" 
                                             href="javascript:void(0)" 
                                             data-id="${city.id}" 
                                             data-state-id="${city.state_id}" 
                                             data-name="${escapeHtml(city.name)}">
                                              <i class="material-symbols-outlined">edit</i> Edit City
                                          </a>
                                      </li>
                                      <li class="single-item">
                                          <a class="dropdown-item delete delete_item delete-city" 
                                             href="javascript:void(0)" 
                                             data-id="${city.id}">
                                              <i class="material-symbols-outlined">delete</i> Delete City
                                          </a>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                    </td>
                  </tr>
                `);
            });
        }).fail(function() {
            console.error('Failed to load cities');
        });
    }

    // ==============================
    // Show success or error message
    // type = bootstrap alert type (success, danger, etc.)
    // text = message content
    // color = custom text color (default green)
    // ==============================
    function showSuccessMessage(type, text, color = '#00BE66') {
        const $msg = $(`
            <div class="alert alert-${type} fade show rounded" 
                role="alert" 
                style="color: ${color}; background: #00BE661A; border: none">
                ${text}
            </div>`);
        $('#message').stop(true, true).html($msg).show();

        // Auto-hide after 3 seconds
        setTimeout(() => {
            $('#message').fadeOut(300, () => $('#message').empty());
        }, 3000);
    }

    // ==============================
    // Highlight field with error
    // Adds "is-invalid" class and shows error message
    // ==============================
    function setFieldError(field, msg) {
        const $i = $(`[name="${field}"]`);
        $i.addClass('is-invalid');
        $i.each(function() {
            const id = $(this).attr('id');
            if (id) {
                $(`#${id}_err`).text(msg);
            }
        });
    }

    // ==============================
    // Clear all form field errors
    // Removes "is-invalid" and clears messages
    // ==============================
    function clearFieldErrors() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    }

    // ==============================
    // Open "Create City" modal
    // Resets form and clears errors
    // ==============================
    $('#openCityModal').on('click', function() {
        $('#cityForm')[0].reset();
        $('#city_id').val('');
        clearFieldErrors();
        $('#cityModal').modal('show');
    });

    // ==============================
    // Edit city (fill form with selected row data)
    // Data comes from HTML data-attributes
    // ==============================
    $(document).on('click', '.edit-city', function() {
        clearFieldErrors();
        const id = $(this).data('id');
        const stateId = $(this).data('state-id');
        const name = $(this).data('name');

        $('#city_id').val(id);
        $('#city_state_id').val(stateId);
        $('#city_name').val(name);
        $('#cityModal').modal('show');
    });

    // ==============================
    // Submit form (create or update city)
    // Handles AJAX POST/PUT request
    // ==============================
    $('#cityForm').on('submit', function(e) {
        e.preventDefault();
        clearFieldErrors();

        const id = $('#city_id').val();
        let payload = {
            state_id: $('#city_state_id').val(),
            name: $('#city_name').val().trim(),
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        let url = '/cities';
        let type = 'POST';
        if (id) {
            payload._method = 'PUT';
            url = `/cities/${id}`;
            type = 'POST'; // Laravel still expects POST with _method override
        }

        $.ajax({
            url: url,
            type: type,
            data: payload,
            success: function(res) {
                showSuccessMessage('success', res.message || (id ? 'City updated' : 'City created'), '#00BE66');
                $('#cityForm')[0].reset();
                $('#city_id').val('');
                $('#cityModal').modal('hide');
                loadCities();
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    const errs = xhr.responseJSON.errors;
                    Object.keys(errs).forEach(k => setFieldError(k, errs[k][0]));
                } else {
                    showSuccessMessage('danger', 'Something went wrong!', '#FFFF00');
                }
            }
        });
    });

    // ==============================
    // Delete city (with SweetAlert confirm)
    // Shows confirmation before sending delete request
    // ==============================
    $(document).on('click', '.delete-city', function(e) {
        e.preventDefault();

        const id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "Deleting this city cannot be undone!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/cities/${id}`,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    }
                })
                .done(function(res) {
                    Swal.fire(
                        'Deleted!',
                        res.message || 'City deleted successfully!',
                        'success'
                    );
                    loadCities();
                })
                .fail(function() {
                    showSuccessMessage('danger', 'City delete failed!', '#FFFF00');
                });
            }
        });
    });

    // ==============================
    // Initial page load
    // Load city list immediately
    // ==============================
    loadCities();

});

    </script>
@endpush
