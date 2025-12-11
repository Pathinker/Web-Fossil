banner =  document.getElementsByClassName("img-banner")[0]
let numeroAleatorio = Math.floor(Math.random() * 3);

console.log(banner,numeroAleatorio)
banner.src =  `src/banner${numeroAleatorio}.jpg`
