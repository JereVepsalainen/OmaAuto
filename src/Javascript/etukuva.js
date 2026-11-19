const d = new Date();
let month = d.getMonth();
let imgsrc = "";

switch(month){
    case 0:
        imgsrc = new URL('../assets/tammikuu.jpg', import.meta.url).href
    break;
    case 1:
        imgsrc = new URL('../assets/helmikuu.jpg', import.meta.url).href
    break;
    case 2:
        imgsrc = new URL('../assets/maaliskuu.png', import.meta.url).href
    break;
    case 3:
        imgsrc = new URL('../assets/huhtikuu.jpg', import.meta.url).href
    break;
    case 4:
        imgsrc = new URL('../assets/toukokuu.jpg', import.meta.url).href
    break;
    case 5:
        imgsrc = new URL('../assets/kesakuu.jpg', import.meta.url).href
    break;
    case 6:
        imgsrc = new URL('../assets/heinakuu.jpg', import.meta.url).href
    break;
    case 7:
        imgsrc = new URL('../assets/elokuu.jpg', import.meta.url).href
    break;
    case 8:
        imgsrc = new URL('../assets/syyskuu.jpg', import.meta.url).href
    break;
    case 9:
        imgsrc = new URL('../assets/lokakuu.jpg', import.meta.url).href
    break;
    case 10:
        imgsrc = new URL('../assets/marraskuu.jpg', import.meta.url).href
    break;
    case 11:
        imgsrc = new URL('../assets/joulukuu.jpg', import.meta.url).href
    break;
    default:
        imgsrc = new URL('../assets/kesakuu.jpg', import.meta.url).href
    break;

}

export default imgsrc