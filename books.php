<?php include 'db.php';
$m=$_SERVER['REQUEST_METHOD'];
if($m=='GET'){ $r=$conn->query("SELECT * FROM books ORDER BY id DESC"); $a=[]; while($x=$r->fetch_assoc())$a[]=$x; echo json_encode($a); }
if($m=='POST'){ $d=json_decode(file_get_contents("php://input"),true);
$s=$conn->prepare("INSERT INTO books(title,author,category,quantity) VALUES(?,?,?,?)");
$s->bind_param("sssi",$d['title'],$d['author'],$d['category'],$d['quantity']); $s->execute(); echo json_encode(['ok'=>1]);}
if($m=='PUT'){ parse_str($_SERVER['QUERY_STRING'],$q); $id=$q['id']; $d=json_decode(file_get_contents("php://input"),true);
$s=$conn->prepare("UPDATE books SET title=?,author=?,category=?,quantity=? WHERE id=?");
$s->bind_param("sssii",$d['title'],$d['author'],$d['category'],$d['quantity'],$id); $s->execute(); echo json_encode(['ok'=>1]);}
if($m=='DELETE'){ parse_str($_SERVER['QUERY_STRING'],$q); $id=(int)$q['id']; $conn->query("DELETE FROM books WHERE id=$id"); echo json_encode(['ok'=>1]);}
?>