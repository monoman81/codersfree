window.preview_image = (e, querySelector) => {
    let input = e.target;
    console.log(input)
    let imgPreview = document.querySelector(querySelector);
    if (!input.files.length) return;
    let file = input.files[0];
    imgPreview.src = URL.createObjectURL(file);
}
