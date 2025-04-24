<template>
  <div class="wave-container">
    <div class="gradient"></div>
    <div class="wave-background"></div>
    <div class="wave-background-upper"></div>
  </div>
</template>

<style scoped>
.wave-container {
  position: fixed; /* Gör att vågbakgrunden ligger fast på skärmen */
  top: 0;
  left: 0;
  width: 100%;
  height: 100%; /* Täcker hela skärmen */
  z-index: -1; /* Placera bakom allt annat */
  overflow: hidden;
}

.gradient {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%; /* Täcker hela skärmen */
  background: linear-gradient(to top, rgba(145, 252, 127, 0.8), rgb(255, 255, 255)); /* Gradient från botten till toppen */
}

.wave-background {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 200%; /* Dubbel bredd för att skapa en sömlös loop */
  height: 90%; /* Justera höjden för att täcka mer av skärmen */
  background: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"%3E%3Cpath fill="%23006400" fill-opacity="0.8" d="M0,160C120,120,240,200,360,160C480,120,600,200,720,160C840,120,960,200,1080,160C1200,120,1320,200,1440,160L1440,320L0,320Z"%3E%3C/path%3E%3C/svg%3E') repeat-x;
  background-size: 50% 100%; /* Ensure background tiles exactly twice */
  animation: wave-loop 5s linear infinite;
}

.wave-background-upper {
  position: absolute;
  bottom: 7vh; /* Placera vågen högre upp */
  left: 0;
  width: 200%; /* Dubbel bredd för att skapa en sömlös loop */
  height: 70%; /* Justera höjden för att täcka mer av skärmen */
  background: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"%3E%3Cpath fill="%234ade80" fill-opacity="0.6" d="M0,160C120,200,240,120,360,160C480,200,600,120,720,160C840,200,960,120,1080,160C1200,200,1320,120,1440,160L1440,320L0,320Z"%3E%3C/path%3E%3C/svg%3E') repeat-x;
  background-size: 50% 100%; /* Ensure background tiles exactly twice */
  animation: wave-loop 7s linear infinite;
}

@keyframes wave-loop {
  0% {
    background-position-x: 0%;
  }
  100% {
    background-position-x: -100%; 
  }
}

</style>


