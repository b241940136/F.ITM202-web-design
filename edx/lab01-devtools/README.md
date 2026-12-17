# Лаб 1 - Developer Tools

Хөтчийн хөгжүүлэгчийн хэрэгслийг (Chrome DevTools) ашиглаж сурсан дасгал. `index.html`-ийг хөтчөөр нээгээд **F12** дарна.

## Хийсэн алхмууд

| Таб | Хийсэн ажил |
|-----|-------------|
| **Elements** | `#title` элементийг сонгож текстийг нь шууд засав. `<li>` элемент нэмж, устгав. |
| **Styles** | `.card`-ийн `background`, `padding` утгыг өөрчилж, `:hover` төлөвийг шалгав. Computed хэсгээс box model-ийг харав. |
| **Console** | `count` хувьсагчийг уншиж, `document.querySelectorAll('li').length` гэж бичиж элементийн тоог олов. `console.log`, `warn`, `table`-ийн гаралтыг харав. |
| **Sources** | Товчны `click` функц дотор breakpoint тавьж, `count`-ийн утгыг алхам алхмаар шалгав. |
| **Network** | Хуудас дахин ачаалахад `index.html`-ийн хүсэлтийн статус (200), хэмжээ, хугацааг харав. |
| **Application** | "localStorage-д хадгалах" товч дарсны дараа `lab1_count` түлхүүрийг Local Storage дотор харав. |
| **Device toolbar** | Ctrl+Shift+M дарж утас, таблетын дэлгэцийн хэмжээнд хуудсыг шалгав. |

## Console дээр туршсан тушаалууд

```js
document.title
document.getElementById('title').style.color = 'red'
count = 10
localStorage.getItem('lab1_count')
```
