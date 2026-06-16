<template>
  <div>
<!-- <map-yandex /> -->

    <nav-bar class="navb"/>
    <map-leaf class="mapl"/>
  </div>
</template>

<script>
 // import MapYandex from '@/components/Map.vue'
import MapLeaf from '@/components/MapLeaf.vue'
import NavBar from '@/components/NavBar.vue'

export default {
  name: 'App',
  components: {
    // MapYandex, 
    MapLeaf, // Зарегистрировали компонент, теперь он доступен как <map-leaf/>
    NavBar   // навбар
  },
}

</script>

<style>
*,
*::before {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  list-style: none;
}
/* @import url("https://fonts.googleapis.com/css2?family=Roboto&display=swap"); */
@import url("https://fonts.googleapis.com/css2?family=Outfit:wght@100;200;300;400;500;600;700;800;900&display=swap");
body,
html {
  width: 100%;
  font-size: 15px;
  font-weight: normal;
  font-family: Arial, Helvetica, sans-serif;
  /* font-family: "Outfit", sans-serif; */
  /* position: relative; */
  /* font-family: "Roboto", sans-serif; */
  /* font-family:Helvetica, Arial, sans-serif; */
  /* font-family: -apple-system,BlinkMacSystemFont,Segoe UI,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol; */
}

.leaflet-touch .leaflet-bar a {
  line-height: 26px;
}

[role="tooltip"] {
  /* Your CSS styles here */
  font-size: 14px; /* Adjust the font size as needed */
  /* Other styles */
}

/* :root, :host {
  --fa-style-family-classic: Arial, Helvetica, sans-serif;
  --fa-font-solid: Arial, Helvetica, sans-serif;
  --fa-font-regular: Arial, Helvetica, sans-serif;
  --fa-font-brands: Arial, Helvetica, sans-serif;
  --fa-style-family-brands: Arial, Helvetica, sans-serif;
} */

/* or 17px */
p {
  display: inline;
  /* font-family: "Roboto" !important; */
  /* font-family:Helvetica, Arial, sans-serif; */
  /* font-family: -apple-system,BlinkMacSystemFont,Segoe UI,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol; */
  font-style: normal;
  font-weight: 400;
  font-size: 14px;
  line-height: 120%;
  color: #0086d1;
}

textarea {
	font: inherit;
}

* {
	scrollbar-width: 0;
}

*::-webkit-scrollbar {
	background-color: transparent;
	width: 12px;
}

*::-webkit-scrollbar-thumb {
	border-radius: 99px;
	background-color: #ddd;
	border: 4px solid #fff;
}



/* a {
  font-size: 1.6rem;
  line-height: 1.5em;
  word-spacing: 0.5em;
  letter-spacing: 0.1em;
  display: inline;
  font-weight: bold;
  padding: 7px;
  font-family: "Roboto", sans-serif;
  font-family:Helvetica, Arial, sans-serif;
  font-family: -apple-system,BlinkMacSystemFont,Segoe UI,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol;
} */

/* a::after {
  display: inline-block;
  font-family: "Roboto", sans-serif;
  font-family:Helvetica, Arial, sans-serif;
  font-family: -apple-system,BlinkMacSystemFont,Segoe UI,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol;
  padding: 5px;
  font-size: 1.6rem;
} */

/* .text {
  font-size: 2.5rem;
  line-height: 1.5em;
  word-spacing: 0.5em;
  letter-spacing: 0.1em;
  font-family: "Roboto", sans-serif;
  font-family:Helvetica, Arial, sans-serif;
  font-family: -apple-system,BlinkMacSystemFont,Segoe UI,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol;
} */

/* .title {
  font-size: 3rem;
  line-height: 1.5em;
  word-spacing: 0.5em;
  letter-spacing: 0.1em;
  padding: 10px;
  font-family: "Roboto", sans-serif;
  font-family:Helvetica, Arial, sans-serif;
  font-family: -apple-system,BlinkMacSystemFont,Segoe UI,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol;
} */

/* .heading {
  font-size: 6rem;
  line-height: 1.5em;
  word-spacing: 0.5em;
  letter-spacing: 0.1em;
  font-family: "Roboto", sans-serif;
  font-family:Helvetica, Arial, sans-serif;
  font-family: -apple-system,BlinkMacSystemFont,Segoe UI,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol;
} */

.centre-text {
  text-align: center;
}

.bold-text {
  font-weight: bold;
}

::-webkit-scrollbar {
  width: 10px;
}

.p {
  background-image: none;
}

/* .h3 {
  font-family: -apple-system,BlinkMacSystemFont,Segoe UI,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol;
  font-style: normal !important;
  font-weight: 600 !important;
  font-size: 16px !important;
  line-height: 19px !important;
  color: #0086d1;
} */

::-webkit-scrollbar {
  width: 10px;
  background-color: #ffffff !important;
}

::-webkit-scrollbar-thumb {
  border-radius: 10px;
  background-color: #37b8ef !important;
}

/* .mapl {
  width: 100%;
  height: 100%;
  position: absolute;
} */

/* ul {
  margin: 0;
  padding: 0;
  list-style: none;
  position: absolute;
} */


.navb{
  position: relative;
  top:7px;
}



</style>




