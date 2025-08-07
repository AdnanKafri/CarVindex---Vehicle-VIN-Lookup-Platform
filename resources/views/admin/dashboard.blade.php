@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- المحتوى الرئيسي -->
            <main role="main" class="col-md-12 px-4 main-content" style="z-index: 1;">
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2 text-gradient">Welcome Admin</h1>
                </div>

                <!-- الرسائل -->
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- نموذج البحث -->
                <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-4">
                    <div class="input-group shadow-sm">
                        <input type="text" name="vin" class="form-control" placeholder="Search by VIN"
                            value="{{ request('vin') }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </form>

                <!-- الجدول -->
                <form method="POST" action="{{ route('admin.cars.bulkDelete') }}" id="bulk-delete-form">
                    @csrf
                    @method('DELETE')

                    <div class="table-responsive">
                        <table class="table table-hover table-dark shadow-sm">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    <th>VIN</th>
                                    <th>Name</th>
                                    <th>Year</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($cars) && $cars->count() > 0)
                                    @foreach ($cars as $car)
                                        <tr>
                                            <td><input type="checkbox" name="cars[]" value="{{ $car->id }}"></td>
                                            <td>{{ $car->vin }}</td>
                                            <td>{{ $car->name }}</td>
                                            <td>{{ $car->year }}</td>
                                            <td>
                                                <a href="{{ route('admin.cars.edit', $car->id) }}"
                                                    class="btn btn-sm btn-warning ripple">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger ripple"
                                                    onclick="confirmDelete({{ $car->id }})">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center">No cars found.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>


                    <!-- Pagination -->
                    @if ($cars && $cars->count() > 0)
                        <div class="pagination-container">
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    <li class="page-item {{ $cars->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $cars->url(1) }}" aria-label="First">
                                            <span aria-hidden="true">&laquo;&laquo;</span>
                                        </a>
                                    </li>
                                    <li class="page-item {{ $cars->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $cars->previousPageUrl() }}" aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                    <li class="page-item disabled">
                                        <span class="page-link">Page {{ $cars->currentPage() }} of
                                            {{ $cars->lastPage() }}</span>
                                    </li>
                                    <li class="page-item {{ $cars->hasMorePages() ? '' : 'disabled' }}">
                                        <a class="page-link" href="{{ $cars->nextPageUrl() }}" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                    <li class="page-item {{ $cars->hasMorePages() ? '' : 'disabled' }}">
                                        <a class="page-link" href="{{ $cars->url($cars->lastPage()) }}" aria-label="Last">
                                            <span aria-hidden="true">&raquo;&raquo;</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <!-- عدد السيارات الكلي -->
                        <div class="total-cars">
                            Total: {{ $cars->total() }} cars
                        </div>
                    @else
                        <p class="text-center">No cars available.</p>
                    @endif

                    <!-- توزيع الأزرار -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3 gap-2">
                        <!-- زر حذف المحدد -->
                        <button type="button" class="btn btn-danger shadow-sm ripple w-100 w-md-auto"
                            onclick="confirmBulkDelete()">
                            <i class="fa fa-trash"></i> Delete Selected Cars
                        </button>

                        <!-- أزرار التصدير -->
                        <div class="d-flex flex-column flex-md-row gap-2 w-100 w-md-auto">
                            <button type="button" class="btn btn-success shadow-sm ripple w-100 w-md-auto"
                                onclick="confirmExportSelected()">
                                <i class="fa fa-download"></i> Export Selected Cars
                            </button>
                            <button type="button" class="btn btn-success shadow-sm ripple w-100 w-md-auto"
                                onclick="confirmExportAll()">
                                <i class="fa fa-download"></i> Export All Cars
                            </button>
                        </div>

                        <!-- زر حذف جميع السيارات -->
                        <button type="button" class="btn btn-danger shadow-sm ripple w-100 w-md-auto"
                            onclick="confirmDeleteAll()">
                            <i class="fa fa-trash"></i> Delete All Cars
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Ripple Effect JS -->
    <script>
        // Ripple Effect
        document.querySelectorAll('.ripple').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                ripple.classList.add('ripple-effect');
                ripple.style.left = `${e.offsetX}px`;
                ripple.style.top = `${e.offsetY}px`;
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 500);
            });
        });

        // تحديد أو إلغاء تحديد جميع السيارات
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('input[name="cars[]"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // تأكيد حذف سيارة واحدة
        function confirmDelete(carId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/car/vin/index/control/panel/admin/cars/delete/${carId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                    'content'),
                                'Content-Type': 'application/json'
                            }
                        }).then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire(
                                    'Deleted!',
                                    'Your car has been deleted.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error!', data.error || 'Failed to delete the car.', 'error');
                            }
                        }).catch(error => {
                            console.error("Error:", error);
                            Swal.fire('Error!', 'An unexpected error occurred.', 'error');
                        });
                }
            });
        }

        // تأكيد حذف السيارات المحددة
        function confirmBulkDelete() {
            const selectedCars = Array.from(document.querySelectorAll('input[name="cars[]"]:checked'))
                .map(checkbox => checkbox.value);

            if (selectedCars.length === 0) {
                Swal.fire('Error', 'No cars selected!', 'error');
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete them!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('bulk-delete-form').submit();
                }
            });
        }

        // تأكيد حذف جميع السيارات
        function confirmDeleteAll() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete all!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch("{{ route('admin.cars.deleteAll') }}", {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    }).then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    }).then(data => {
                        Swal.fire(
                            'Deleted!',
                            data.message || 'All cars have been deleted.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }).catch(error => {
                        Swal.fire('Error', 'Failed to delete cars!', 'error');
                        console.error("Fetch error:", error);
                    });
                }
            });
        }

        // تأكيد تصدير السيارات المحددة
        function confirmExportSelected() {
            const selectedCars = Array.from(document.querySelectorAll('input[name="cars[]"]:checked'))
                .map(checkbox => checkbox.value);

            if (selectedCars.length === 0) {
                Swal.fire('Error', 'No cars selected!', 'error');
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to export ${selectedCars.length} selected car(s).`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, export!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch("{{ route('admin.cars.exportSelected') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            selected_cars: selectedCars
                        })
                    }).then(response => {
                        if (!response.ok) throw new Error("Failed to export cars!");
                        return response.blob();
                    }).then(blob => {
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement("a");
                        a.href = url;
                        a.download = "selected_cars.json";
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        Swal.fire("Exported!", "Selected cars have been exported.", "success");
                    }).catch(error => {
                        console.error("Export Error:", error);
                        Swal.fire("Error", "Failed to export selected cars!", "error");
                    });
                }
            });
        }

        // تأكيد تصدير جميع السيارات
        function confirmExportAll() {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to export all cars?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, export all!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('admin.cars.exportAll') }}";

                    // افترض أن التصدير ناجح بعد ثانية (يمكن تعديل الوقت)
                    setTimeout(() => {
                        Swal.fire({
                            title: 'Exported!',
                            text: 'All cars have been exported successfully.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    }, 1000); // انتظر ثانية واحدة قبل إظهار الرسالة
                }
            });

        }
    </script>
@endsection
