// bootstrap application with required js dependency
import "./bootstrap";
import "./registerVueComponents";


// import.meta.glob(["../template**"]);

import.meta.glob([
    "../assets/images/**",
    // '../fonts/**',
    "../assets/icons/**",
]);

$(document).on("select2:open", () => {
    document.querySelector(".select2-search__field").focus();
});
