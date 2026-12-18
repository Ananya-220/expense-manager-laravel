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

            {!! $dataTable->table(['class' => 'table table-bordered']) !!}

            <x-modal id="editCategoryModal" title="Edit Category">

                <form id="editCategoryForm" method="POST">

                    @csrf
                    @method('PUT')

                    <input type="hidden" id="edit_id" name="id">

                    <x-form.input label="Name" name="name" id="edit_name" />

                    <label>Status</label>
                    <select id="edit_status" name="status" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>

                    <br>

                    <div class="text-end">
                        <x-button type="submit">
                            Update
                        </x-button>
                    </div>

                </form>
            </x-modal>

            <x-modal id="deleteCategoryModal" title="Delete Category">
                <p>
                    Are you sure you want to delete the category
                    <strong id="deleteCategoryName"></strong>?
                </p>

                <form id="deleteCategoryForm" method="POST">

                    @csrf
                    @method('DELETE')

                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            Delete
                        </button>
                    </div>
                </form>

            </x-modal>

        </div>

    </x-table-card>

    @push('scripts')

        {!! $dataTable->scripts() !!}

        <script src="{{ asset('js/category.js') }}"></script>

        @if ($errors->any())
            <script>
                $(function() {
                    $('#categoryModal').modal('show');
                });
            </script>
        @endif

    @endpush

</x-layout>
