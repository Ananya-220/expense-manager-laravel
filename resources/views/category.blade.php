<x-layout title="BudgeIT - Category">

    <x-page-heading>

        <x-button type="button" data-toggle="modal" data-target="#categoryModal">

            + Add Category

        </x-button>

        <x-modal id="categoryModal" title="Add Category">

            <form action="{{ route('category.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <x-form.input label="Name" type="text" class="form-control" name="name" id="categoryName"
                        placeholder="Category Name" />
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" class="form-select" name="status">
                        <option value="">Select Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                    @error('status')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div><br>

                <div class="text-end">

                    <x-button type="submit">

                        Add Category

                    </x-button>

                </div>

            </form>

        </x-modal>

    </x-page-heading>

    <x-table-card title="Categories Table" tableId="categoryTable">

        <div class="table-responsive">

            <table class="table table-bordered datatable">

                <thead align="center">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody align="center">
                    @forelse ($categories as $key => $category)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                <x-badge :text="$category->status ? 'Active' : 'Inactive'" />
                            </td>
                            <td class="table-data align-top" align="center">
                                <div class="d-grid gap-2 mx-auto d-md-block">
                                    <x-button type="button" class="btn btn-success btn-sm" data-toggle="modal"
                                        data-target="#editCategory{{ $category->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                            <path
                                                d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325" />
                                        </svg>
                                    </x-button>


                                    <x-button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#deleteCategory{{ $category->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                            <path
                                                d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5" />
                                        </svg>
                                    </x-button>
                                </div>
                            </td>
                        </tr>

                        <x-modal id="editCategory{{ $category->id }}" title="Edit Category">

                            <form action="{{ route('category.update', $category) }}" method="POST">

                                @csrf
                                @method('PUT')

                                <x-form.input label="Name" type="text" class="form-control" name="name"
                                    id="categoryName{{ $category->id }}" value="{{ $category->name }}" />



                                <label>Status</label>

                                <select class="form-select" name="status">

                                    <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>



                                <br>

                                <div class="text-end">

                                    <x-button type="submit" class="btn-sm">
                                        Update Category
                                    </x-button>

                                </div>


                            </form>

                        </x-modal>

                        <x-modal id="deleteCategory{{ $category->id }}" title="Delete Category">

                            <div class="text-center">

                                <h5>
                                    Are you sure you want to delete
                                    <strong>{{ $category->name }}</strong>?
                                </h5>

                                <br>

                                <form action="{{ route('category.destroy', $category) }}" method="POST">

                                    @csrf
                                    @method('DELETE')


                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">

                                        Cancel

                                    </button>


                                    <button type="submit" class="btn btn-danger btn-sm">

                                        Delete

                                    </button>


                                </form>

                            </div>

                        </x-modal>

                    @empty

                        <tr>
                            <td colspan="4" align="center">No Records Found</td>
                        </tr>
                    @endforelse


                </tbody>
            </table>
        </div>

    </x-table-card>

    @push('scripts')
        @if ($errors->any())
            <script>
                $(document).ready(function() {
                    $('#categoryModal').modal('show');
                });
            </script>
        @endif
    @endpush

</x-layout>
