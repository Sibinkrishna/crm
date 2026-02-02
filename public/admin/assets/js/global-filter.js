function applyFilter(url, page = 1)
{
    let box = $('.filter-box');

    let params = {
        search: box.find('.filter-search').val(),
        from: box.find('.filter-from').val(),
        to: box.find('.filter-to').val(),
        status: box.find('.filter-status').val(),
        category_id: box.find('.filter-category').val(),
        page: page
    };

    // 🧠 Save filter to URL
    let query = new URLSearchParams(params).toString();
    window.history.replaceState({}, '', '?' + query);

    $.get(url, params, function (res) {
        $('#table-data').html(res.view);
    });
}

// Auto trigger
$(document).on('keyup change', '.filter-box input, .filter-box select', function () {
    applyFilter(filterUrl);
});

// Pagination
$(document).on('click', '.pagination a', function (e) {
    e.preventDefault();
    applyFilter(filterUrl, $(this).attr('href').split('page=')[1]);
});

// Reset
$(document).on('click', '.reset-filter', function () {
    $('.filter-box').find('input,select').val('');
    applyFilter(filterUrl);
});
