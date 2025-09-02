$(document).ready(function () {
  // When the production technology is selected from the dropdown, change the URL
    $('#product-overview-technology-filter').on('change', function() {
        location.href = urlAddParameter(location.href, 'technologyId', this.value);
      });
})