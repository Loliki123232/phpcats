<?php  $index ='text-white'; include 'header.php';?>
<?php
$arr = [1,2,3,4,5,6,7];
for($i=0;$i<count($arr);$i++)
{
echo $arr[$i] . ', ';
}
echo '<br>';
foreach($arr as $el)
{
    echo $el . ', ';
}
echo '<br>';
$i=0;
while($i<7)
{
    echo $arr[$i] . ', ';
    $i++;
}
?>
<?php include 'footer.php';?>