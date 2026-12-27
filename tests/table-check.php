<?php
// CLI only. Run after loading WordPress and MaxLab Core. No database writes.
if(PHP_SAPI!=='cli'||!defined('ABSPATH')) exit;
$table=str_replace('MsoTableGrid','ml-technical',file_get_contents(__DIR__.'/specifications.html'));
$sample='<p class="intro">0</p>'.$table.$table;
$out=ml_clean_technical_tables($sample);
foreach(['<tr>'=>22,'<td'=>38,'<th '=>10,'rowspan="6"'=>2,'rowspan="3"'=>2,'colspan="3"'=>2,
    '<td>0</td>'=>2,'<td></td>'=>2,'≤ 0.15 µm × 3'=>2,'≥ −5 ± 0.02'=>2,'<caption>'=>2,
    '<strong>100W</strong>'=>2,'<br>'=>2,'<sup>2</sup>'=>2,'<sub>2</sub>'=>2,'1800px'=>0,'<p class="intro">'=>1] as $str=>$count){
    if(substr_count($out,$str)!==$count) throw new RuntimeException('Sai cấu trúc '.$str.' '.substr_count($out,$str));
}
if(ml_clean_technical_tables($out)!==$out) throw new RuntimeException('Bảng đổi sau lần lưu thứ hai.');
if(ml_clean_technical_tables('<table class="old"></table>')!=='<table class="old"></table>') throw new RuntimeException('Bảng cũ bị đổi.');
echo "OK hai bảng, ô gộp, ô trống, số 0 và ký hiệu.\n";
