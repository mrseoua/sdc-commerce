<?php
defined('ABSPATH') || exit;
add_action('admin_menu',static function(){
    add_submenu_page('woocommerce','Регіони та склади SDC','Регіони та склади','manage_woocommerce','sdc-regions','sdc_regions_admin_page');
});
function sdc_regions_admin_page(): void {
    if(!current_user_can('manage_woocommerce'))return;
    $regions=get_option('sdc_regions_v1',sdc_regions_defaults());
    if(!is_array($regions))$regions=sdc_regions_defaults();
    $warehouses=sdc_warehouses();
    if(isset($_POST['sdc_regions_save'])){
        check_admin_referer('sdc_regions_save');
        $raw=isset($_POST['regions'])&&is_array($_POST['regions'])?wp_unslash($_POST['regions']):[];
        $new=$regions;$seen=[];
        foreach(array_slice($raw,0,200) as $row){
            if(!is_array($row))continue;
            $id=sanitize_key((string)($row['id']??''));$label=sanitize_text_field((string)($row['label']??''));
            if(!$label||!preg_match('/^[a-z0-9-]{1,40}$/D',$id)||in_array($id,['ua','vn-preview'],true)||isset($seen[$id]))continue;
            $seen[$id]=true;
            $phone=preg_replace('/[^+0-9]/','',(string)($row['phone']??''));
            if(!preg_match('/^\+[1-9][0-9]{7,14}$/D',$phone))$phone='';
            $new[$id]=['label'=>$label,'phone'=>$phone,'phone_label'=>sanitize_text_field((string)($row['phone_label']??''))?:$phone,'enabled'=>!empty($row['enabled'])];
        }
        $raw=isset($_POST['warehouses'])&&is_array($_POST['warehouses'])?wp_unslash($_POST['warehouses']):[];
        $neww=$warehouses;$seen=[];
        foreach(array_slice($raw,0,500) as $row){
            if(!is_array($row))continue;
            $id=sanitize_key((string)($row['id']??''));$city=sanitize_key((string)($row['region']??''));$label=sanitize_text_field((string)($row['label']??''));
            if(!preg_match('/^[a-z0-9-]{1,40}$/D',$id)||!$label||!isset($new[$city])||isset($seen[$id]))continue;
            $seen[$id]=true;
            $neww[$id]=['region'=>$city,'label'=>$label,'address'=>sanitize_text_field((string)($row['address']??'')),'manager_email'=>sanitize_email((string)($row['manager_email']??'')),'enabled'=>!empty($row['enabled'])];
        }
        update_option('sdc_regions_v1',$new,false);update_option('sdc_warehouses_v1',$neww,false);$regions=$new;$warehouses=$neww;
        echo '<div class="notice notice-success"><p>Налаштування збережено.</p></div>';
    }
    echo '<div class="wrap"><h1>Регіони та склади SDC</h1><p>Єдиний каталог України. Додавайте регіони та склади, потім призначайте пропозиції у вкладці «Запаси» товару. ID після створення не змінюйте. Щоб вимкнути регіон або склад, зніміть позначку «Активний». Для додавання нового рядка збережіть поточний.</p><p>Ціни, залишки та e-mail менеджерів зберігаються як довідкові дані. Автоматичний розрахунок кошика та надсилання замовлень за складами ще не ввімкнені.</p><form method="post">';
    wp_nonce_field('sdc_regions_save');
    $table=static function($name,$rows,$fields){
        echo '<table class="widefat striped"><thead><tr>';
        foreach($fields as $label)echo '<th>'.esc_html($label).'</th>';
        echo '</tr></thead><tbody>';
        $rows['']=[];
        $i=0;
        foreach($rows as $id=>$row){
            echo '<tr>';
            foreach($fields as $key=>$label){
                $value=$key==='id'?$id:($row[$key]??'');
                $field=$name.'['.$i.']['.$key.']';
                echo '<td>';
                if($key==='enabled')echo '<input type="checkbox" name="'.esc_attr($field).'" value="1" '.checked((bool)$value,true,false).' aria-label="'.esc_attr($label).'">';
                else echo '<input type="'.($key==='manager_email'?'email':'text').'" name="'.esc_attr($field).'" value="'.esc_attr($value).'" aria-label="'.esc_attr($label).'" '.($key==='id'&&$id!==''?'readonly':'').' style="width:100%;min-width:85px">';
                echo '</td>';
            }
            echo '</tr>';$i++;
        }
        echo '</tbody></table>';
    };
    echo '<h2>Міста / регіони</h2>';
    $table('regions',$regions,['id'=>'ID (латиниця)','label'=>'Назва','phone'=>'Телефон +380','phone_label'=>'Відображення телефону','enabled'=>'Активний']);
    echo '<h2>Склади</h2>';
    $table('warehouses',$warehouses,['id'=>'ID складу','region'=>'ID регіону','label'=>'Назва','address'=>'Адреса','manager_email'=>'E-mail менеджера','enabled'=>'Активний']);
    submit_button('Зберегти','primary','sdc_regions_save');
    echo '</form></div>';
}
add_action('woocommerce_product_options_inventory_product_data',static function(){
    global $post;
    if(!$post||!current_user_can('edit_post',$post->ID))return;
    $p=wc_get_product($post->ID);if(!$p)return;
    $offers=$p->get_meta('_sdc_warehouse_offers_v1',true);if(!is_array($offers))$offers=[];
    echo '<div class="options_group show_if_simple"><p class="form-field"><strong>Регіональні пропозиції SDC</strong><br>Довідкові ціни та залишки. Не змінюють загальну ціну, залишок або кошик.</p>';
    wp_nonce_field('sdc_warehouse_offers','sdc_warehouse_offers_nonce');
    foreach(sdc_warehouses() as $id=>$w){
        if(empty($w['enabled']))continue;
        $o=$offers[$id]??[];
        echo '<p class="form-field"><label>'.esc_html($w['label'].' ('.$w['region'].')').'</label><select name="sdc_warehouse_offers['.esc_attr($id).'][status]">';
        foreach([''=>'Не призначено','local'=>'Місцева пропозиція (наявність уточнюйте)','request'=>'Під замовлення'] as $v=>$label)echo '<option value="'.esc_attr($v).'" '.selected($o['status']??'',$v,false).'>'.esc_html($label).'</option>';
        echo '</select><br><span>Ціна за одиницю:</span> <input type="number" min="0" step="any" name="sdc_warehouse_offers['.esc_attr($id).'][price]" value="'.esc_attr($o['price']??'').'" style="width:90px;float:none"><br><span>Залишок:</span> <input type="number" min="0" step="any" name="sdc_warehouse_offers['.esc_attr($id).'][stock]" value="'.esc_attr($o['stock']??'').'" style="width:90px;float:none"></p>';
    }
    echo '</div>';
});
add_action('woocommerce_admin_process_product_object',static function($p){
    if(!$p->is_type('simple')||!current_user_can('edit_post',$p->get_id())||!isset($_POST['sdc_warehouse_offers_nonce'])||!is_string($_POST['sdc_warehouse_offers_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sdc_warehouse_offers_nonce'])),'sdc_warehouse_offers'))return;
    $raw=isset($_POST['sdc_warehouse_offers'])&&is_array($_POST['sdc_warehouse_offers'])?wp_unslash($_POST['sdc_warehouse_offers']):[];
    $out=$p->get_meta('_sdc_warehouse_offers_v1',true);if(!is_array($out))$out=[];
    foreach(sdc_warehouses() as $id=>$w){
        if(empty($w['enabled'])||!array_key_exists($id,$raw))continue;
        $o=$raw[$id]??[];if(!is_array($o))continue;
        $status=$o['status']??'';
        if(!in_array($status,['local','request'],true)){unset($out[$id]);continue;}
        $out[$id]=['status'=>$status];
        foreach(['price','stock'] as $k){$v=$o[$k]??'';if(is_scalar($v)&&is_numeric($v)&&is_finite((float)$v)&&(float)$v>=0)$out[$id][$k]=wc_format_decimal($v);}
    }
    $p->update_meta_data('_sdc_warehouse_offers_v1',$out);
});
