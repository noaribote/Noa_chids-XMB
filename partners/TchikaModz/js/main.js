let alert = false;
const interval = setInterval(()=>{
    document.title = alert
    ? 'TchikaModz | PROJECTS': 'TchikaModz | PARTNER';
    alert = !alert;
},3000);
