$=jQuery;
$(document).ready(function(){
    $(document).on('change','#filter-cat',function()
    {   console.log('gg');
        console.log($(this).val());
        window.location.href=$(this).val();
    })});



