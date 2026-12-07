document.addEventListener("DOMContentLoaded", function() {
  console.log("By Noa_chid");
  const date = new Date();
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: 'numeric', minute: 'numeric', second: 'numeric'};
  console.log(date.toLocaleDateString('en-US', options));
  });
