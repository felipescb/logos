{{-- VLibras: Brazilian Sign Language (Libras) accessibility widget --}}
<div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
        <div class="vw-plugin-top-wrapper"></div>
    </div>
</div>
<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function initVLibras() {
            if (window.VLibras && window.VLibras.Widget) {
                try {
                    new window.VLibras.Widget();
                } catch (error) {
                    console.warn('VLibras initialization failed:', error);
                }
            } else {
                setTimeout(initVLibras, 100);
            }
        }
        initVLibras();
    });
</script>
