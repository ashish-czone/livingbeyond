Vue.prototype.routeUrl = function(url, replacements){

    url = url.replace(/\w+/g, function(all) { return replacements[all] || all; });
    return url;
}

