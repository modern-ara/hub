jQuery(function($){
  $('#dwb-select-all').on('change',function(){
    $('#dwb-publish-form input[name="product_ids[]"]').prop('checked',this.checked);
  });

  function filterSelect($select,$search,attribute){
    if(!$select.length) return;
    var term=($search.val()||'').toString().trim().toLocaleLowerCase();
    var province=$('#dwb-province-select').val()||'';
    $select.find('option').each(function(){
      if(!this.value){this.hidden=false;return;}
      var matchesText=!term||$(this).text().toLocaleLowerCase().indexOf(term)!==-1;
      var matchesProvince=!attribute||!province||$(this).attr(attribute)===province;
      this.hidden=!(matchesText&&matchesProvince);
    });
    var selected=$select.find('option:selected');
    if(selected.length&&selected[0].hidden) $select.val('');
  }
  function refreshLocation(){
    filterSelect($('#dwb-province-select'),$('#dwb-province-search'),null);
    filterSelect($('#dwb-city-select'),$('#dwb-city-search'),'data-province');
  }
  $('#dwb-province-search,#dwb-city-search').on('input',refreshLocation);
  $('#dwb-province-select').on('change',function(){
    $('#dwb-city-select').val('');
    $('#dwb-city-search').val('');
    refreshLocation();
  });
  if($('#dwb-province-select').length) refreshLocation();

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

    $form.find('.dwb-dynamic-fields').each(function(){
      var productId=String($(this).data('product-id')||'');
      if(!productId) return;
      if(!data[productId]) data[productId]={};
      $(this).find('.dwb-dynamic-field').each(function(){
        var $field=$(this), uid=String($field.attr('data-field-uid')||''), type=String($field.attr('data-field-type')||'');
        if(!uid) return;
        var $controls=$field.find(':input[name^="decoome_fields["]');
        if(!$controls.length) return;
        var $checks=$controls.filter(':checkbox');
        if($checks.length){
          var values=[];
          $checks.each(function(){if(this.checked) values.push(String(this.value));});
          if(values.length) data[productId][uid]=values;
          else if(type==='multipleSelect'||type==='checkBox') data[productId][uid]=[];
          return;
        }
        var $control=$controls.filter(':enabled').first();
        if($control.length) data[productId][uid]=$control.val()==null?'':String($control.val());
      });
    });
    $form.find('input[name="dwb_fields_json"]').remove();
    $('<input>',{type:'hidden',name:'dwb_fields_json',value:JSON.stringify(data)}).appendTo($form);
    $form.find('[name^="decoome_fields["]').prop('disabled',true);
  });
});
