$(document).ready(function () {
    // When the production technology is selected from the dropdown, change the URL
    $('#machine-park-technology-filter').on('change', function() {
        location.href = urlAddParameter(location.href, 'technologyId', this.value);
    });

        // When the year is selected from the dropdown, change the URL
        $('#machine-park-year-filter').on('change', function() {
            location.href = urlAddParameter(location.href, 'year', this.value);
        });
})