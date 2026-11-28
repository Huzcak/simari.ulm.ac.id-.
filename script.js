
// TOMBOL KEMBALI KE ATAS
const backTop = document.getElementById("backTop");

if (backTop) {
    backTop.addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
}


// EFEK TOMBOL KEMBALI KE ATAS
window.addEventListener("scroll", function () {

    if (!backTop) return;

    if (window.scrollY > 300) {
        backTop.style.display = "block";
    } else {
        backTop.style.display = "none";
    }

});
