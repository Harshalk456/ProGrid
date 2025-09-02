/**
 * Method used to parse the url and add a new parameter without
 * continually appending it
 *
 * @param {*} url
 * @param {*} param
 * @param {*} value
 *
 * @returns
 */

function urlAddParameter(url, param, value) {
    var hash = {};
    var parser = document.createElement("a");
    parser.href = url;
    var parameters = parser.search.split(/\?|&/);

    for (var i = 0; i < parameters.length; i++) {
        if (!parameters[i]) {
            continue;
        }

        var paramsArray = parameters[i].split("=");
        hash[paramsArray[0]] = paramsArray[1];
    }

    hash[param] = value;

    var list = [];

    Object.keys(hash).forEach(function (key) {
        list.push(key + "=" + hash[key]);
    });

    parser.search = "?" + list.join("&");

    return parser.href;
}
