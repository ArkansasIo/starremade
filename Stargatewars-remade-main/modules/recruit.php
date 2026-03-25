<?php
include_once("../config.php");
$pagegen = new page_gen();
$pagegen->round_to = 4;
$pagegen->start();
$s = new Game();
function getRecruiter($link) {
    global $conn;
    $q = "SELECT * FROM `userdata`";
    $v = $conn->query($q);
    while ($row = $v->fetch_assoc()) {
        $q2 = "SELECT * FROM `userdata` WHERE `link` = '".$row['link']."'";
        $v2 = $conn->query($q2);
        $temp = $v2->fetch_assoc();
        $r = "SELECT * FROM `recruit_ips` WHERE `uid` = '".$temp['uid']."' AND `ip` = '".$_SERVER['REMOTE_ADDR']."'";
        $r2 = $conn->query($r);
        $count = $r2->num_rows;
        if ($count <= 0) {
            $q4 = "INSERT INTO `recruit_ips` (`recruitID`,`uid`,`ip`) VALUES ('','".$temp['uid']."','".$_SERVER['REMOTE_ADDR']."');";
            $q3 = "UPDATE `units` SET `untrained` = `untrained` + 4 WHERE `uid` = '".$temp['uid']."'";
            $conn->query($q3);
            $conn->query($q4);
            return $temp;
        } else {
            return "Error";
        }
    }
}
$recruit = $_GET['id'];
$recruiter = getRecruiter($recruit);
if ($recruiter == "Error") {
    // header("Location: index.php?strErr=user with that recruit link does not exist!");
}
$msg = $_GET['strErr'];
$recruit = $_GET['id'];
$recruiter = getRecruiter($recruit);
if ($recruiter == "Error") {
    // header("Location: index.php?strErr=user with that recruit link does not exist!");
}
$msg = $_GET['strErr'];
?>
<html>
<head>
</head>
<body>
<center>
<table width="100%" cellspacing="1" cellpadding="5">
    <tr>
        <td>
            <div align="left">
                <?php echo "<center><b><i>" . $msg . "</i></b></center>"; ?>
                <p><br>
                <?php if ($recruiter == "Error") { ?>
                    <strong>Welcome To <?php echo $subs['{TITLE}']; ?> NewCommer! </strong></p>
                    <p>It is a pleasure to have you here. Although I regret to inform you <br>
                    That your IP has already clicked this link.<br>
                    How about you join up, if not already, get others to click your link.<br>
                    <a href="index.php">Join Now</a><br>
                    </p>
                <?php } else { ?>
                    <strong>Welcome To <?php echo $subs['{TITLE}']; ?> NewCommer! </strong></p>
                    <p>It is a pleasure to have you here. By clicking this enlistment link you have recruited<br>
                    4 troops into the armies of <?php echo $recruiter['uname']; ?>.<br>
                    If you would like to continue to form your empire click the link below.<br>
                    <a href="index.php">Join Now</a><br>
                    </p>
                <?php } ?>
            </div>
        </td>
    </tr>
</table><br>
<?php echo "Query Count: " . $s->queryCount . "<br>"; $pagegen->stop(); print('page generation time: ' . $pagegen->gen()); ?>
</center>
</body>
</html>
