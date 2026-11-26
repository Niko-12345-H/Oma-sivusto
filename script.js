const palaute = document.querySelector('#palaute');
const laskuri = document.querySelector('#laskuri');
if (palaute && laskuri) {
  palaute.addEventListener('input', () => {
    laskuri.textContent = `${palaute.value.length} merkkiä`;
  });
}
