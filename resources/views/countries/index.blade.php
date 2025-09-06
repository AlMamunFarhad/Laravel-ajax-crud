@extends('layouts.app')
@section('main')
    <div class="dashboard__card bg__white padding-20 radius-10">
        <h5 class="dashboard__card__header__title">Countries</h5>
        <div class="dashboard__card__inner border_top_1">
            <div class="dashboard__inventory__table custom_table">
                <div id="message" class="mb-3"></div>
                <!-- Trigger button -->
                <button type="button" class="mb-4 status_btn completed" data-bs-toggle="modal" data-bs-target="#countryModal"
                    style="border: none">
                    Create Country
                </button>
                <table id="countryTable">
                    <thead>
                        <tr>
                            <th>COUNTRY</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <!-- Country Modal -->
            <div class="modal fade" id="countryModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Manage Country</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        {{-- Modal body --}}
                        <div class="modal-body">
                            <form action="{{ route('countries.store') }}" method="POST" id="countryForm">
                                @csrf
                                <input type="hidden" id="country_id" name="country_id">
                                <div class="mb-3">
                                    <label for="country_name" class="form-label">Country Name</label>
                                    <input type="text" class="form-control" id="country_name" name="country_name">
                                    <div class="invalid-feedback" id="country_name_err"></div>
                                </div>
                                <button type="submit" class="status_btn completed" style="border: none">Save</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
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
            // Load countries and populate table
            // ==============================
            function loadCountries() {
                $.get('/countries')
                    .done(function(response) {
                        if (response.success) {
                            const $tb = $('#countryTable tbody');
                            $tb.empty();

                            response.data.forEach((country) => {
                                $tb.append(`
                            <tr data-id="${country.id}" class="table_row">
                                <td>${escapeHtml(country.name)}</td>
                                <td>
                                    <div class="action__icon d-flex justify-content-end">
                                        <div class="action__icon__item">
                                            <div class="btn-group">
                                                <a href="javascript:void(0)" class="icon" data-bs-toggle="dropdown">
                                                    <i class="material-symbols-outlined">more_vert</i>
                                                </a>
                                                <ul class="dropdown-menu">
                                                    <li class="single-item">
                                                        <a class="dropdown-item edit" href="javascript:void(0)">
                                                            <i class="material-symbols-outlined">edit</i> Edit Country
                                                        </a>
                                                    </li>
                                                    <li class="single-item delete-country">
                                                        <a class="dropdown-item delete delete-country delete_item" href="javascript:void(0)">
                                                            <i class="material-symbols-outlined">delete</i> Delete Country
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
                        } else {
                            console.error('Failed to load countries');
                        }
                    })
                    .fail(function(err) {
                        console.error('AJAX error', err);
                    });
            }

            // Initial load
            loadCountries();

            // ==============================
            // Show success/error message
            // ==============================
            function showSuccessMessage(type, text, color = '#00BE66') {
                const $msg = $(`
            <div class="alert alert-${type} fade show rounded" 
                role="alert" 
                style="color: ${color}; background: #00BE661A; border: none">
                ${text}
            </div>`);
                $('#message').stop(true, true).html($msg).show();

                setTimeout(() => {
                    $('#message').fadeOut(300, () => $('#message').empty());
                }, 3000);
            }

            // ==============================
            // Validation helpers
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

            function clearFieldErrors() {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            }

            // ==============================
            // Submit form (create/update)
            // ==============================
            $('#countryForm').on('submit', function(e) {
                e.preventDefault();
                clearFieldErrors();

                const id = $('#country_id').val();
                const payload = {
                    country_name: $('#country_name').val().trim(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                };

                let url = '/countries';
                let method = 'POST';

                if (id) {
                    url = `/countries/${id}`;
                    method = 'PUT';
                }

                $.ajax({
                    url: url,
                    method: method,
                    data: payload,
                    success: function(res) {
                        showSuccessMessage('success', res.message || (id ? 'Country Updated' :
                            'Country Created'));
                        $('#countryForm')[0].reset();
                        $('#country_id').val('');
                        $('#countryModal').modal('hide');
                        loadCountries();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(k => setFieldError(k, errs[k][0]));
                        } else {
                            showSuccessMessage('danger', 'Something went wrong.', '#FFFF00');
                        }
                    }
                });
            });

            // ==============================
            // Edit button
            // ==============================
            $(document).on('click', '.edit', function() {
                const $row = $(this).closest('tr');
                const id = $row.data('id');
                const name = $row.find('td:first').text().trim();

                $('#country_id').val(id);
                $('#country_name').val(name);
                $('#countryModal').modal('show');
            });

            // ==============================
            // Delete button
            // ==============================
            $(document).on('click', '.delete-country', function() {
                const $row = $(this).closest('tr');
                const id = $row.data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Deleting this country will also remove all associated states and cities.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                                url: `/countries/${id}`,
                                type: 'DELETE'
                            })
                            .done(res => {
                                Swal.fire('Deleted!', res.message ||
                                    'Country deleted successfully.', 'success');
                                $row.fadeOut(300, function() {
                                    $(this).remove();
                                });
                            })
                            .fail(_ => {
                                Swal.fire('Error!', 'Delete failed. Please try again.',
                                'error');
                            });
                    }
                });
            });

        }); // document.ready end



        // // ==============================
        // // Escape HTML to prevent XSS
        // // Converts &, ", ', <, > into safe entities
        // // ==============================
        // function escapeHtml(str) {
        //     if (!str) return '';
        //     return String(str)
        //         .replace(/&/g, '&amp;')
        //         .replace(/"/g, '&quot;')
        //         .replace(/'/g, '&#39;')
        //         .replace(/</g, '&lt;')
        //         .replace(/>/g, '&gt;');
        // }

        // // ==============================
        // // Load countries and populate table
        // // Calls /countries endpoint and renders rows
        // // ==============================
        // function loadCountries() {
        //     $.get('/countries')
        //         .done(function(response) {
        //             if (response.success) {
        //                 const $tb = $('#countryTable tbody');
        //                 $tb.empty();

        //                 // Loop through countries and append rows
        //                 response.data.forEach((country) => {
        //                     $tb.append(`
    //                 <tr data-id="${country.id}" class="table_row">
    //                     <td>${escapeHtml(country.name)}</td>
    //                     <td>
    //                         <div class="action__icon d-flex justify-content-end">
    //                             <div class="action__icon__item">
    //                                 <div class="btn-group">
    //                                     <a href="javascript:void(0)" class="icon" data-bs-toggle="dropdown">
    //                                         <i class="material-symbols-outlined">more_vert</i>
    //                                     </a>
    //                                     <ul class="dropdown-menu">
    //                                         <li class="single-item">
    //                                             <a class="dropdown-item edit" href="javascript:void(0)">
    //                                                 <i class="material-symbols-outlined">edit</i> Edit Country
    //                                             </a>
    //                                         </li>
    //                                         <li class="single-item delete-country">
    //                                             <a class="dropdown-item delete delete-country delete_item" href="javascript:void(0)">
    //                                                 <i class="material-symbols-outlined">delete</i> Delete Country
    //                                             </a>
    //                                         </li>
    //                                     </ul>
    //                                 </div>
    //                             </div>
    //                         </div>
    //                     </td>
    //                 </tr>
    //             `);
        //                 });
        //             } else {
        //                 console.error('Failed to load countries');
        //             }
        //         })
        //         .fail(function(err) {
        //             console.error('AJAX error', err);
        //         });
        // }

        // // Initial load
        // loadCountries();

        // // ==============================
        // // Show success/error message
        // // type = bootstrap alert type
        // // text = content
        // // color = custom text color (default green)
        // // ==============================
        // function showSuccessMessage(type, text, color = '#00BE66') {
        //     const $msg = $(`
    // <div class="alert alert-${type} fade show rounded" 
    //     role="alert" 
    //     style="color: ${color}; background: #00BE661A; border: none">
    //     ${text}
    // </div>`);
        //     $('#message').stop(true, true).html($msg).show();

        //     // Auto-hide after 3s
        //     setTimeout(() => {
        //         $('#message').fadeOut(300, () => $('#message').empty());
        //     }, 3000);
        // }

        // // ==============================
        // // Set field-level validation error
        // // field = input name attribute
        // // msg = validation message
        // // ==============================
        // function setFieldError(field, msg) {
        //     const $i = $(`[name="${field}"]`);
        //     $i.addClass('is-invalid');

        //     $i.each(function() {
        //         const id = $(this).attr('id');
        //         if (id) {
        //             $(`#${id}_err`).text(msg);
        //         }
        //     });
        // }

        // // ==============================
        // // Clear all field-level errors
        // // Removes 'is-invalid' and clears error text
        // // ==============================
        // function clearFieldErrors() {
        //     $('.is-invalid').removeClass('is-invalid');
        //     $('.invalid-feedback').text('');
        // }

        // // ==============================
        // // Submit form (create or update country)
        // // Decides POST or PUT based on hidden ID
        // // ==============================
        // $('#countryForm').on('submit', function(e) {
        //     e.preventDefault();
        //     clearFieldErrors();

        //     const id = $('#country_id').val();
        //     const payload = {
        //         country_name: $('#country_name').val().trim(),
        //         _token: $('meta[name="csrf-token"]').attr('content')
        //     };

        //     let url = '/countries';
        //     let method = 'POST';

        //     if (id) {
        //         url = `/countries/${id}`;
        //         method = 'PUT';
        //     }

        //     $.ajax({
        //         url: url,
        //         method: method,
        //         data: payload,
        //         success: function(res) {
        //             showSuccessMessage('success', res.message || (id ? 'Country Updated' :
        //                 'Country Created'), '#00BE66');
        //             $('#countryForm')[0].reset();
        //             $('#country_id').val('');
        //             $('#countryModal').modal('hide');
        //             loadCountries();
        //         },
        //         error: function(xhr) {
        //             if (xhr.status === 422 && xhr.responseJSON?.errors) {
        //                 const errs = xhr.responseJSON.errors;
        //                 Object.keys(errs).forEach(k => setFieldError(k, errs[k][0]));
        //             } else {
        //                 showSuccessMessage('danger', 'Something went wrong.', '#FFFF00');
        //             }
        //         }
        //     });
        // });

        // // ==============================
        // // Edit country button
        // // Populates modal form with row data
        // // ==============================
        // $(document).on('click', '.edit', function() {
        //     const $row = $(this).closest('tr');
        //     const id = $row.data('id');
        //     const name = $row.find('td:first').text().trim();

        //     $('#country_id').val(id);
        //     $('#country_name').val(name);
        //     $('#countryModal').modal('show');
        // });

        // // ==============================
        // // Delete country (with SweetAlert confirm)
        // // Also warns user states & cities will be deleted
        // // ==============================
        // $(document).on('click', '.delete-country', function() {
        //     const $row = $(this).closest('tr');
        //     const id = $row.data('id');

        //     Swal.fire({
        //         title: 'Are you sure?',
        //         text: "Deleting this country will also remove all associated states and cities. This action cannot be undone.",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#3085d6',
        //         cancelButtonColor: '#d33',
        //         confirmButtonText: 'Yes, delete it!',
        //         cancelButtonText: 'Cancel'
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             $.ajax({
        //                     url: `/countries/${id}`,
        //                     type: 'DELETE'
        //                 })
        //                 .done(res => {
        //                     Swal.fire(
        //                         'Deleted!',
        //                         res.message || 'Country deleted successfully.',
        //                         'success'
        //                     );
        //                     $row.fadeOut(300, function() {
        //                         $(this).remove();
        //                     });
        //                 })
        //                 .fail(_ => {
        //                     Swal.fire(
        //                         'Error!',
        //                         'Delete failed. Please try again.',
        //                         'error'
        //                     );
        //                 });
        //         }
        //     });
        // });
    </script>
@endpush
