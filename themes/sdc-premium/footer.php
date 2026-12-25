<?php defined('ABSPATH') || exit; ?>
<?php $sdc_footer_region=function_exists('sdc_rseo_current')?(sdc_rseo_current()['region']??''):''; if($sdc_footer_region): $r=sdc_regions()[$sdc_footer_region]??[]; ?>
<footer class="sdc-catalog-footer"><div class="sp-wrap sdc-rseo-footer-local"><a href="<?php echo esc_url(sdc_rseo_url($sdc_footer_region)?:home_url('/')); ?>"><strong>SDC · <?php echo esc_html($r['label']??'Регіон'); ?></strong></a><?php if(!empty($r['phone'])): ?><a href="<?php echo esc_url('tel:'.$r['phone']); ?>"><?php echo esc_html($r['phone_label']??$r['phone']); ?></a><?php endif; ?><a href="<?php echo esc_url(home_url('/')); ?>">Вся Україна</a></div>
<?php if($sdc_footer_region==='kr'&&!empty($GLOBALS['sdc_menu_credit_terms'])&&function_exists('sdc_kr_packshot_credits')): ?><div class="sp-wrap sdc-menu-image-provenance"><?php sdc_kr_packshot_credits(array_values($GLOBALS['sdc_menu_credit_terms'])); ?></div><?php endif; ?>
</footer>
<?php else: ?>
<footer class="sdc-catalog-footer"><div class="sp-wrap"><a href="<?php echo esc_url(home_url('/')); ?>"><strong>SDC</strong></a><span>Будівельні матеріали · Кривий Ріг · Дніпро</span><a href="<?php echo esc_url(home_url('/').'#sp-delivery'); ?>">Контакти</a></div></footer>
<?php endif; wp_footer(); ?></body></html>
