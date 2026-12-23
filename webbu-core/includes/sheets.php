<?php
defined('ABSPATH') || exit;
// Small, bounded OOXML workbooks. Only the first data sheet and literal cells are accepted.
function ml_headers(){
    return ['id'=>'ID','model'=>'Model','title'=>'Tên sản phẩm','lang'=>'Ngôn ngữ','terms'=>'Danh mục','maker'=>'Thương hiệu','origin'=>'Xuất xứ',
        'summary'=>'Mô tả ngắn','content'=>'Nội dung','features'=>'Đặc điểm','uses'=>'Ứng dụng','specs'=>'Thông số','images'=>'Ảnh','documents'=>'PDF','video'=>'Video','status'=>'Trạng thái'];
}
function ml_sheet_write($file,$rows,$xlsx){
    if(!$xlsx){
        $out=fopen($file,'wb');
        fwrite($out,"\xEF\xBB\xBF");
        foreach($rows as $row){
            foreach($row as &$cell) if(preg_match('/^(?:[\s\x00-\x20]*[=+@\-]|0\d|[\t\r\n])/u',(string)$cell)) $cell="'".$cell;
            unset($cell);
            fputcsv($out,$row,',','"','');
        }
        fclose($out);
        return;
    }
    if(!class_exists('ZipArchive') || !class_exists('XMLWriter')) throw new RuntimeException('Cần PHP ZIP và XMLWriter.');
    $z=new ZipArchive();
    if($z->open($file,ZipArchive::CREATE|ZipArchive::OVERWRITE)!==true) throw new RuntimeException('Không ghi được XLSX.');
    $ns='http://schemas.openxmlformats.org/';
    $office=$ns.'officeDocument/2006/relationships';
    $sheet=$ns.'spreadsheetml/2006/main';
    $z->addFromString('[Content_Types].xml','<Types xmlns="'.$ns.'package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
    foreach(['_rels/.rels'=>['officeDocument','xl/workbook.xml'],'xl/_rels/workbook.xml.rels'=>['worksheet','worksheets/sheet1.xml']] as $path=>[$type,$target]){
        $z->addFromString($path,'<Relationships xmlns="'.$ns.'package/2006/relationships"><Relationship Id="rId1" Type="'.$office.'/'.$type.'" Target="'.$target.'"/></Relationships>');
    }
    $z->addFromString('xl/workbook.xml','<workbook xmlns="'.$sheet.'" xmlns:r="'.$office.'"><sheets><sheet name="MaxLab" sheetId="1" r:id="rId1"/></sheets></workbook>');
    $xml=new XMLWriter();
    $xml->openMemory();
    $xml->startElementNS(null,'worksheet',$sheet);
    $xml->startElement('sheetData');
    $n=0;
    foreach($rows as $row){
        ++$n;
        $xml->startElement('row');$xml->writeAttribute('r',(string)$n);
        foreach(array_values($row) as $i=>$cell){
            if(mb_strlen((string)$cell)>32767) throw new RuntimeException('Ô vượt giới hạn Excel. Dùng CSV.');
            $xml->startElement('c');$xml->writeAttribute('r',chr(65+$i).$n);
            $xml->writeAttribute('t','inlineStr');$xml->startElement('is');$xml->writeElement('t',(string)$cell);
            $xml->endElement();$xml->endElement();
        }
        $xml->endElement();
        if($n%50===0 && strlen($xml->outputMemory(false))>12000000) throw new RuntimeException('Hãy chia nhỏ danh sách.');
    }
    $xml->endElement();$xml->endElement();
    $z->addFromString('xl/worksheets/sheet1.xml',$xml->outputMemory());
    if(!$z->close()) throw new RuntimeException('Lỗi hoàn tất ZIP.');
}
function ml_sheet_xml($zip,$path){
    $info=$zip->statName($path);
    if(!$info || $info['size']>14000000) throw new RuntimeException('Thiếu trang tính hoặc dung lượng quá lớn.');
    $raw=$zip->getFromName($path);
    if(!$raw || preg_match('/<!DOCTYPE|<!ENTITY|\x00/i',$raw)) throw new RuntimeException('XML không hợp lệ.');
    $xml=simplexml_load_string($raw,'SimpleXMLElement',LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);
    if($xml===false) throw new RuntimeException('Không đọc được XML.');
    return $xml;
}
function ml_sheet_read($path,$ext){
    $rows=[];
    if($ext==='csv'){
        $fp=fopen($path,'rb');
        if(fread($fp,3)!=="\xEF\xBB\xBF") rewind($fp);
        while(($row=fgetcsv($fp,0,',','"',''))!==false){
            if(count($rows)>500 || count($row)>26) throw new RuntimeException('Tối đa 500 dòng và 26 cột.');
            foreach($row as &$v){
                if(!mb_check_encoding((string)$v,'UTF-8') || strpos((string)$v,chr(0))!==false) throw new RuntimeException('CSV phải dùng UTF-8.');
                $v=preg_replace("/^'(?=\\s*[=+@-]|0\\d|[\\t\\r\\n])/",'',(string)$v);
            }
            unset($v);
            $rows[]=$row;
        }
        fclose($fp);
    }elseif($ext==='xlsx' && class_exists('ZipArchive') && function_exists('simplexml_load_string')){
        $zip=new ZipArchive();
        if($zip->open($path)!==true) throw new RuntimeException('Không đọc được XLSX.');
        $strings=[];
        for($i=0;$i<$zip->numFiles;$i++) if(preg_match('/vbaProject|macrosheet/i',$zip->getNameIndex($i))) throw new RuntimeException('Không nhận macro.');
        if($zip->locateName('xl/sharedStrings.xml')!==false){
            foreach(ml_sheet_xml($zip,'xl/sharedStrings.xml')->si as $s) $strings[]=implode('',array_map('strval',$s->xpath('.//*[local-name()="t"]')));
        }
        foreach(ml_sheet_xml($zip,'xl/worksheets/sheet1.xml')->sheetData->row as $line){
            if(count($rows)>500) throw new RuntimeException('Tối đa 500 dòng.');
            $row=[];
            foreach($line->c as $cell){
                if(isset($cell->f) || !preg_match('/^([A-Z])\d+$/',(string)$cell['r'],$m)) throw new RuntimeException('Chỉ dùng giá trị, cột A–Z. Không dùng công thức.');
                $type=(string)$cell['t'];
                $v=(string)$cell->v;
                if($type==='s') $v=$strings[(int)$v]??'';
                if($type==='inlineStr') $v=implode('',array_map('strval',$cell->xpath('.//*[local-name()="t"]')));
                $row[ord($m[1])-65]=$v;
            }
            if($row) $rows[]=$row;
        }
        $zip->close();
    }else throw new RuntimeException('Cần CSV UTF-8 hoặc XLSX và PHP ZipArchive, SimpleXML.');
    if(count($rows)<2) throw new RuntimeException('Thiếu tiêu đề hoặc dữ liệu.');
    return $rows;
}
