var addTooltip = function(tooltipText, cssClass) {
    // Add tooltip for fields
    var icon = $("<i/>", {
        class: "icon-exclamation-sign",
    });

    var tooltip = $("<a/>", {
        "data-toggle": "tooltip",
        "data-placement": "top",
        title: tooltipText,
    });

    tooltip.append(icon);
    $("." + cssClass).append(tooltip);
};
