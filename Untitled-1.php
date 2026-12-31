<?php
$conn=mysqli_connect('localhost','root','','d_1');
if(!$conn){
    die("connection failed");
}
$search=$_POST['search']??$_GET['search']??"";
$sort=$_POST['sort']??$_GET['sort']??"ASC";
if($sort!='DESC'){
    $sort='ASC';
}
$keyword="%$search%";
$page=isset($_GET['page'])?(int)$_GET['page']:1;
$limit=isset($_GET['limit'])?(int)$_GET['limit']:5;
if(isset($_POST['limit'])){
    $limit=$_POST['limit'];
    $page=1;
}
if(!in_array($limit,[5,10,15,20])){
    $limit=5;
}
$offset=($page-1)*$limit;
$count_result=mysqli_query($conn,"SELECT COUNT(*) as total FROM employees WHERE name like '$keyword'");
$count_row=mysqli_fetch_assoc($count_result);
$total=$count_row['total'];
$total_pages=(int)ceil($total/$limit);
?>
<form method="get">
    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search);?>">
    <input type="hidden" name="sort" value="<?php echo $sort;?>">
    <select name="limit" onchange="this.form.submit()">
        <option value="5" <?php echo ($limit==5)?"selected":"";?>>5</option>
        <option value="10" <?php echo ($limit==10)?"selected":"";?>>10</option>
        <option value="15" <?php echo ($limit==15)?"selected":"";?>>15</option>
        <option value="20" <?php echo ($limit==20)?"selected":"";?>>20</option>
    </select>  
</form>
<?php
$result1=mysqli_query($conn,"SELECT COUNT(*) as total,SUM(salary) as total_salary,SUM(id) as total_ids FROM ( SELECT id,salary FROM employees WHERE name like '$keyword' ORDER BY name $sort LIMIT $limit OFFSET $offset)AS page_records ");
$row=mysqli_fetch_assoc($result1);
$total_salary=$row['total_salary'];
$total_ids=$row['total_ids'];
$result=mysqli_query($conn,"SELECT id,name,salary,email FROM employees WHERE name like '$keyword' ORDER BY name $sort LIMIT $limit OFFSET $offset") ;
?>
<form method="post">
    <input type="hidden" name="limit" value="<?php echo $limit;?>">
    <input type="text" name="search" value="<?php echo htmlspecialchars($search);?>">;
    <button type="submit" name="sort" value="ASC">ASC</button>
    <button type="submit" name="sort" value="DESC">DESC</button>
</form>
<h3>search result summary</h3>
TOTAL RECORDS:<?php echo $total;?><br>
SUM OF SALARY:<?php echo $total_salary??0;?><br>
SUM OF IDS:<?php echo $total_ids??0;?><br>
<h3>employee list</h3>
<?php
while($row=mysqli_fetch_assoc($result)){
    echo $row['id']."|".$row['name']."|".$row['email']."|".$row['salary']."<br>";
}
if($page>1){
    $prev=$page-1;
    echo "<a href='?page=$prev&limit=$limit&search=".urlencode($search)."&sort=$sort'>prev | </a>";
}
for($i=1;$i<=$total_pages;$i++){
    echo "<a href='?page=$i&limit=$limit&search=".urlencode($search)."&sort=$sort'> $i </a>";
}
if($page<$total_pages){
    $next=$page+1;
    echo "<a href='?page=$next&limit=$limit&search=".urlencode($search)."&sort=$sort'> |next</a>";
}
mysqli_free_result($result);
mysqli_free_result($result1);
mysqli_free_result($count_result);
mysqli_close($conn);
?>





