// console.log("Expense JS Loaded");
$(document).ready(function () {

    // FILTER EXPENSE
    $(document).on('change',
        '#category_filter, #payment_filter, #month_filter',
        function () {

            $('#expenseTable').DataTable().ajax.reload();

        });

    $('#applyExpenseFilter').click(function () {

        $('#expenseTable').DataTable().ajax.reload();

    });

    // VIEW EXPENSE
    $(document).on('click', '.viewExpenseBtn', function () {

        // console.log("View clicked");

        let id = $(this).data('id');

        $.ajax({
            url: '/expense/' + id,
            type: 'GET',
            success: function (response) {

                // console.log(response);
                // console.log(response.category);

                $('#view_exp_name').text(response.exp_name);

                let date = new Date(response.added_date);
                let day = String(date.getDate()).padStart(2, '0');
                let month = String(date.getMonth() + 1).padStart(2, '0');
                let year = date.getFullYear();
                let formattedDate = `${day}-${month}-${year}`;
                $('#view_added_date').text(formattedDate);

                $('#view_category').text(response.category.name);
                $('#view_payment_mode').text(response.payment_mode);
                $('#view_amount').text(response.amount);
                $('#view_details').text(response.details);

                if (response.bill_upload) {
                    $('#view_bill').attr('src', '/bills/' + response.bill_upload).show();
                    $('#no_bill_msg').hide();
                }
                else {
                    $('#view_bill').hide();
                    $('#no_bill_msg').show();
                }

                $('#viewExpenseModal').modal('show');
            },

            error: function (xhr, status, error) {

                console.log("View Expense Error");
                console.log("Status:", status);
                console.log("Error:", error);
                console.log(xhr.responseText);

            }
        });

    });


    // EDIT EXPENSE
    $(document).on('click', '.editExpenseBtn', function () {

        let id = $(this).data('id');

        $.ajax({
            url: '/expense/' + id,
            type: 'GET',
            success: function (response) {

                $('#edit_id').val(response.id);
                $('#edit_category_id').val(response.category_id);
                $('#edit_exp_name').val(response.exp_name);
                $('#edit_amount').val(response.amount);
                $('#edit_payment_mode').val(response.payment_mode);
                $('#edit_details').val(response.details);
                $('#edit_added_date').val(response.added_date.substring(0, 10));

                $('#editExpenseForm')
                    .attr('action', '/expense/' + response.id);

                if (response.bill_upload) {

                    $('#current_bill')
                        .attr('src', '/bills/' + response.bill_upload)
                        .show();

                } else {

                    $('#current_bill').hide();

                }

                $('#editExpenseModal').modal('show');
            },

            error: function (xhr, status, error) {

                console.log("Edit Expense Error");
                console.log("Status:", status);
                console.log("Error:", error);
                console.log(xhr.responseText);

            }

        });

    });


    // DELETE EXPENSE
    $(document).on('click', '.deleteExpenseBtn', function () {

        let id = $(this).data('id');
        let name = $(this).data('name');

        $('#deleteExpenseName').text(name);

        $('#deleteExpenseForm')
            .attr('action', '/expense/' + id);

        $('#deleteExpenseModal').modal('show');

    });

});
