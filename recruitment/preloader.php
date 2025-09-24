<style>
    #preloader {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.8);
        z-index: 99999;
        display: none;
        justify-content: center;
        align-items: center;
    }
    #preloader:after {
        content: '';
        width: 40px;
        height: 40px;
        border: 5px solid #007bff;
        border-top: 5px solid transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
<div id="preloader"></div>
<script>
function start_load() {
    $('#preloader').show();
}
function end_load() {
    $('#preloader').hide();
}
</script>