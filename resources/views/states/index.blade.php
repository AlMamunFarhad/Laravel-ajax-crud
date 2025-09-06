@extends('layouts.app')
@section('main')
    <div class="dashboard__card bg__white padding-20 radius-10">
        <h5 class="dashboard__card__header__title">States</h5>
        <div class="dashboard__card__inner border_top_1">
            <div class="dashboard__inventory__table custom_table">
                <div id="message" class="mb-3"></div>
                <!-- Trigger button -->
                <button type="button" class="mb-4 status_btn completed" data-bs-toggle="modal" data-bs-target="#stateModal"
                    style="border: none">
                    Create State
                </button>
                <table id="stateTable">
                    <thead>
                        <tr>
                            <th>COUNTRY</th>
                            <th>STATE</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <!-- State Modal -->
            <div class="modal fade" id="stateModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="stateModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="stateModalLabel">Manage State</h1>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <form id="stateForm" action="{{ route('states.store') }}" method="POST">
                                @csrf
                                <input type="hidden" id="state_id" name="state_id">

                                <div class="mb-3">
                                    <label for="state_country_id" class="form-label">Country</label>
                                    <select id="state_country_id" name="country_id" class="form-control">
                                        <option value="">Select Country</option>
                                        @foreach (\App\Models\Country::all() as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback" id="state_country_id_err"></div>
                                </div>

                                <div class="mb-3">
                                    <label for="state_name" class="form-label">State Name</label>
                                    <input type="text" class="form-control" id="state_name" name="name">
                                    <div class="invalid-feedback" id="state_name_err"></div>
                                </div>

                                <button type="submit" class="status_btn completed" style="border: none">Save</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div> <!-- End State Modal -->
        </div>
    </div>
@endsection
@push('styles')
    <style>
        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
    </style>
@endpush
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
            // Show success/error message
            // type = bootstrap alert type
            // text = content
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

                // Auto-hide after 3s
                setTimeout(() => {
                    $('#message').fadeOut(300, () => $('#message').empty());
                }, 3000);
            }

            // ==============================
            // Clear all validation errors
            // Removes 'is-invalid' and error texts
            // prefix (optional) if multiple forms use same errors
            // ==============================
            function clearFieldErrors(prefix = '') {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            }

            // ==============================
            // Set field-level validation error
            // field = input name
            // msg = validation message
            // ==============================
            function setFieldError(field, msg) {
                const $els = $(`[name="${field}"]`);
                $els.addClass('is-invalid');
                $els.each(function() {
                    const id = $(this).attr('id');
                    if (id) {
                        $(`#${id}_err`).text(msg);
                    }
                });
            }

            // ==============================
            // Load states and populate table
            // Accepts optional countryId filter
            // ==============================
            function loadStates(countryId = null) {
                let url = '/states';
                if (countryId) url += '?country_id=' + countryId;

                $.get(url)
                    .done(function(res) {
                        if (!res.success) return;
                        const $tb = $('#stateTable tbody');
                        $tb.empty();

                        // Loop through states
                        res.data.forEach((state) => {
                            const countryIdVal = state.country_id ?? (state.country ? state.country.id :
                                '');
                            const countryName = state.country ? state.country.name : 'N/A';

                            // Append state row with edit/delete buttons
                            $tb.append(`
                        <tr data-id="${state.id}">
                            <td>${escapeHtml(countryName)}</td>
                            <td>${escapeHtml(state.name)}</td>
                            <td>
                                <div class="action__icon d-flex justify-content-end">
                                    <div class="action__icon__item">
                                        <div class="btn-group">
                                            <a href="javascript:void(0)" class="icon" data-bs-toggle="dropdown">
                                                <i class="material-symbols-outlined">more_vert</i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li class="single-item">
                                                    <!-- Edit button with data attributes -->
                                                    <a class="dropdown-item edit-state" href="javascript:void(0)"
                                                        data-id="${state.id}"
                                                        data-country-id="${countryIdVal}"
                                                        data-name="${escapeHtml(state.name)}">
                                                        <i class="material-symbols-outlined">edit</i> Edit State
                                                    </a>
                                                </li>
                                                <li class="single-item">
                                                    <a class="dropdown-item delete-state delete delete_item" href="javascript:void(0)"
                                                        data-id="${state.id}">
                                                        <i class="material-symbols-outlined">delete</i> Delete State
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
                    })
                    .fail(function(err) {
                        console.error('Failed to load states', err);
                    });
            }

            // ==============================
            // Edit state handler
            // Populates modal form with state data
            // ==============================
            $(document).on('click', '.edit-state', function() {
                clearFieldErrors();

                const id = $(this).data('id');
                const countryId = $(this).data('country-id');
                const name = $(this).data('name');

                $('#state_id').val(id);
                $('#state_country_id').val(countryId);
                $('#state_name').val(name);
                $('#stateModal').modal('show');
            });

            // ==============================
            // Submit create/update state
            // Handles POST (create) and PUT (update)
            // ==============================
            $('#stateForm').on('submit', function(e) {
                e.preventDefault();
                clearFieldErrors();

                const id = $('#state_id').val();
                let payload = {
                    country_id: $('#state_country_id').val(),
                    name: $('#state_name').val().trim(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                };

                let url = '/states';
                let type = 'POST';
                if (id) {
                    payload._method = 'PUT';
                    url = `/states/${id}`;
                    type = 'POST'; // Laravel expects POST + _method
                }

                $.ajax({
                    url: url,
                    type: type,
                    data: payload,
                    success: function(res) {
                        showSuccessMessage('success', res.message || (id ? 'State updated' :
                            'State created'), '#00BE66');
                        $('#stateForm')[0].reset();
                        $('#state_id').val('');
                        $('#stateModal').modal('hide');
                        loadStates();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(k => setFieldError(k, errs[k][0]));
                        } else {
                            showSuccessMessage('danger', 'Something went wrong!', '#FFFF00');
                        }
                    }
                });
            });

            // ==============================
            // Delete state handler
            // SweetAlert confirm before AJAX delete
            // ==============================
            $(document).on('click', '.delete-state', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                Swal.fire({
                    title: "Are you sure?",
                    text: "Deleting this state will also remove all its related cities!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it",
                    cancelButtonText: "Cancel"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                                url: `/states/${id}`,
                                type: 'POST',
                                data: {
                                    _method: 'DELETE',
                                    _token: $('meta[name="csrf-token"]').attr('content')
                                }
                            })
                            .done(function(res) {
                                Swal.fire(
                                    'Deleted!',
                                    res.message || 'State deleted successfully!',
                                    'success'
                                );
                                loadStates();
                            })
                            .fail(function() {
                                showSuccessMessage('danger', 'State delete failed!', '#FFFF00');
                            });
                    }
                });
            });

            // ==============================
            // Initial load
            // Fetch and display states on page ready
            // ==============================
            loadStates();

        }); // document ready end

    </script>
@endpush
