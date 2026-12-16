$(document).ready(function () {
    
    // EDIT CATEGORY
    $(document).on('click', '.editCategoryBtn', function () {

        let id = $(this).data('id');

        $.ajax({
            url: '/category/' + id,
            type: 'GET',
            success: function (response) {

                // console.log(response);

                $('#edit_id').val(response.id);
                $('#edit_name').val(response.name);
                $('#edit_status').val(response.status);

                $('#editCategoryForm')
                    .attr('action', '/category/' + response.id);

                $('#editCategoryModal').modal('show');
            } ,
            error: function (xhr, status, error) {

                console.log("Edit Category Error");
                console.log("Status:", status);
                console.log("Error:", error);
                console.log(xhr.responseText);

            }
        });

    });


    // DELETE CATEGORY
    $(document).on('click', '.deleteCategoryBtn', function () {

        let id = $(this).data('id');
        let name = $(this).data('name');

        $('#deleteCategoryName').text(name);

        $('#deleteCategoryForm')
            .attr('action', '/category/' + id);

        $('#deleteCategoryModal').modal('show');

    });

});
