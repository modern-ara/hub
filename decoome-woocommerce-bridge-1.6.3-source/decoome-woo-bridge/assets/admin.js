jQuery(function($){
  $('#dwb-select-all').on('change',function(){
    $('#dwb-publish-form input[name="product_ids[]"]').prop('checked',this.checked);
  });
  function loadDecoomeFields($select){
    var productId=$select.data('product-id'), value=$select.val(), $target=$('#dwb-fields-'+productId);
    if(!productId||!$target.length) return;
    if(!value){$target.html('<span class="dwb-fields-empty">ابتدا دسته مقصد دکومی را انتخاب کنید.</span>');return;}
    var parts=value.split(':');
    $target.html('<span class="dwb-fields-loading">در حال دریافت فیلدهای اختصاصی دکومی…</span>');
    $.post(DWBFields.ajaxUrl,{action:'dwb_get_category_fields',nonce:DWBFields.nonce,product_id:productId,level:parts[0],category_id:parts[1]})
      .done(function(response){
        if(response&&response.success&&response.data&&typeof response.data.html==='string') $target.html(response.data.html);
        else $target.html(response&&response.data&&response.data.html?response.data.html:'<span class="dwb-field-error">دریافت فیلدهای این دسته‌بندی ناموفق بود. صفحه را تازه‌سازی کنید.</span>');
      }).fail(function(xhr){
        var html=xhr.responseJSON&&xhr.responseJSON.data&&xhr.responseJSON.data.html;
        $target.html(html||'<span class="dwb-field-error">ارتباط با منبع فیلدهای دکومی برقرار نشد. انتشار این آگهی بدون فیلدها انجام نمی‌شود.</span>');
      });
  }
  $('.dwb-category-select').each(function(){loadDecoomeFields($(this));});
  $(document).on('change','.dwb-category-select',function(){loadDecoomeFields($(this));});

  $('#dwb-review-form').on('submit',function(e){
    var $form=$(this), blocked=false, data={};
    $form.find('.dwb-fields-container').each(function(){
      if($(this).find('.dwb-fields-loading,.dwb-field-error').length) blocked=true;
    });
    $form.find('.dwb-category-select').each(function(){if(!$(this).val()) blocked=true;});
    if(blocked){e.preventDefault();window.alert('ابتدا دسته مقصد و دریافت کامل فیلدهای دکومی را برای همه محصولات بررسی کنید.');return false;}
    $form.find('[name^="decoome_fields["]').each(function(){
      var name=this.name, match=name.match(/^decoome_fields\[(\d+)\]\[([^\]]+)\](?:\[\])?$/);
      if(!match) return;
      var productId=match[1], uid=match[2];
      if(!data[productId]) data[productId]={};
      if(this.type==='checkbox'){
        if(!this.checked) return;
        if(!Array.isArray(data[productId][uid])) data[productId][uid]=[];
        data[productId][uid].push(this.value);
      } else data[productId][uid]=$(this).val();
    });
    $form.find('input[name="dwb_fields_json"]').remove();
    $('<input>',{type:'hidden',name:'dwb_fields_json',value:JSON.stringify(data)}).appendTo($form);
    $form.find('[name^="decoome_fields["]').prop('disabled',true);
  });
});
