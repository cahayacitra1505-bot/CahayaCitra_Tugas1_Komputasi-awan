<?php
    include_once 'database.php';
    session_start();
    if (!(isset($_SESSION['NIM']))) {
        header("location:login.php");
    } else {
        $name = $_SESSION['name'];
        $NIM = $_SESSION['NIM'];
        include_once 'database.php';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome | Online Quiz System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/bootstrap-theme.min.css"/>
    <link rel="stylesheet" href="css/welcome.css">
    <link rel="stylesheet" href="css/font.css">
    <script src="js/jquery.js" type="text/javascript"></script>
    <script src="js/bootstrap.min.js" type="text/javascript"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("form").on("submit", function(event) {
                var checked = $("input[name='ans']:checked").length > 0;
                if (!checked) {
                    alert("Harap pilih salah satu jawaban.");
                    event.preventDefault();
                    return false;
                }
                $(this).find(":submit").attr("disabled", "disabled");
            });
        });
    </script>
</head>
<body>
    <!-- Existing HTML content -->
    <nav class="navbar navbar-default title1">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#"><b>Online Quiz System</b></a>
            </div>
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-left">
                    <li <?php if (@$_GET['q']==1) echo 'class="active"'; ?>><a href="welcome.php?q=1"><span class="glyphicon glyphicon-home" aria-hidden="true"></span>&nbsp;Halaman Utama<span class="sr-only">(current)</span></a></li>
                    <li <?php if (@$_GET['q']==2) echo 'class="active"'; ?>><a href="welcome.php?q=2"><span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span>&nbsp;Riwayat Kuis</a></li>
                    <li <?php if (@$_GET['q']==3) echo 'class="active"'; ?>><a href="welcome.php?q=3"><span class="glyphicon glyphicon-stats" aria-hidden="true"></span>&nbsp;Ranking &#40;Belum berfungsi&#41;</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="logout.php?q=welcome.php"><span class="glyphicon glyphicon-log-out" aria-hidden="true"></span>&nbsp;Keluar</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <br><br>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php if (@$_GET['q']==1) {
                    $result = mysqli_query($con, "SELECT * FROM quiz ORDER BY date DESC") or die('Error');
                    if (mysqli_num_rows($result) == 0) {
                        echo '<div class="panel"><div class="table-responsive"><table class="table table-striped title1"><tr><td><center>Semua kuis telah diisi, silahkan hubungi admin apabila ada kesalahan. Terimakasih</center></td></tr></table></div></div>';
                    } else {
                        echo '<div class="panel"><div class="table-responsive"><table class="table table-striped title1">
                            <tr><td><center><b>No.</b></center></td><td><center><b>Topik</b></center></td><td><center><b>Jumlah Pertanyaan</b></center></td><td><center><b>Nilai</center></b></td><td><center><b>Aksi</b></center></td></tr>';
                        $c = 1;
                        $quiz_available = false;
                        while ($row = mysqli_fetch_array($result)) {
                            $title = $row['title'];
                            $total = $row['total'];
                            $sahi = $row['sahi'];
                            $eid = $row['eid'];
                            $q12 = mysqli_query($con, "SELECT score FROM history WHERE eid='$eid' AND NIM='$NIM'") or die('Error98');
                            $rowcount = mysqli_num_rows($q12);
                            if ($rowcount == 0) {
                                echo '<tr><td><center>'.$c++.'</center></td><td><center>'.$title.'</center></td><td><center>'.$total.'</center></td><td><center>'.$sahi*$total.'</center></td><td><center><b><a href="welcome.php?q=quiz&step=2&eid='.$eid.'&n=1&t='.$total.'" class="btn sub1" style="color:black;margin:0px;background:#1de9b6"><span class="glyphicon glyphicon-new-window" aria-hidden="true"></span>&nbsp;<span class="title1"><b>Start</b></span></a></b></center></td></tr>';
                                $quiz_available = true;
                            }
                        }
                        if (!$quiz_available) {
                            echo '<tr><td colspan="5"><center><br>Semua kuis telah diisi, silahkan hubungi admin apabila ada kesalahan. Terimakasih<br>&nbsp;</center></td></tr>';
                        }
                        echo '</table></div></div>';
                    }
                }?>

                <?php
                if (@$_GET['q'] == 'quiz' && @$_GET['step'] == 2) {
                    $eid = @$_GET['eid'];
                    $sn = @$_GET['n'];
                    $total = @$_GET['t'];
                    $q = mysqli_query($con, "SELECT * FROM questions WHERE eid='$eid' AND sn='$sn'");
                    echo '<div class="panel" style="margin:5%">';
                    while ($row = mysqli_fetch_array($q)) {
                        $qns = $row['qns'];
                        $qid = $row['qid'];
                        echo '<b>Pertanyaan &nbsp;' . $sn . '&nbsp;::<br /><br />' . $qns . '</b><br /><br />';
                    }
                    $q = mysqli_query($con, "SELECT * FROM options WHERE qid='$qid'");
                    echo '<form action="update.php?q=quiz&step=2&eid=' . $eid . '&n=' . $sn . '&t=' . $total . '&qid=' . $qid . '" method="POST" class="form-horizontal">
                        <br />';
                    while ($row = mysqli_fetch_array($q)) {
                        $option = $row['option'];
                        $optionid = $row['optionid'];
                        echo '<input type="radio" name="ans" value="' . $optionid . '">&nbsp;' . $option . '<br /><br />';
                    }
                    echo '<br /><button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-lock" aria-hidden="true"></span>&nbsp;Submit</button></form></div>';
                }

                if (@$_GET['q'] == 'result' && @$_GET['eid']) {
                    $eid = @$_GET['eid'];
                    $q = mysqli_query($con, "SELECT * FROM history WHERE eid='$eid' AND NIM='$NIM'") or die('Error157');
                    echo '<div class="panel">
                        <center><h1 class="title" style="color:#660033">Hasil</h1></center><br /><br />';
                    while ($row = mysqli_fetch_array($q)) {
                        $s = $row['score'];
                        $w = $row['wrong'];
                        $r = $row['sahi'];
                        $qa = $row['level'];
                        echo '<center><b>Skor Total Anda&nbsp;:&nbsp;' . $s . '</b></center><br />';
                        echo '<table class="table table-striped title1" style="font-size:20px;font-weight:1000;">';
                        echo '<tr style="color:#66CCFF"><td>Total Pertanyaan</td><td>' . $qa . '</td></tr>
                            <tr style="color:#99CC32"><td>Jawaban Benar&nbsp;<span class="glyphicon glyphicon-ok-circle" aria-hidden="true"></span></td><td>' . $r . '</td></tr>
                            <tr style="color:red"><td>Jawaban Salah&nbsp;<span class="glyphicon glyphicon-remove-circle" aria-hidden="true"></span></td><td>' . $w . '</td></tr>
                            <tr style="color:#66CCFF"><td>Skor&nbsp;<span class="glyphicon glyphicon-star" aria-hidden="true"></span></td><td>' . $s . '</td></tr>';
                        echo '</table>';
                    }
                }
                ?>
                                <?php
                    if(@$_GET['q']== 2) 
                    {
                        $q=mysqli_query($con,"SELECT * FROM history WHERE NIM='$NIM' ORDER BY date DESC " )or die('Error197');
                        echo  '<div class="panel title">
                        <table class="table table-striped title1" >
                        <tr style="color:black;"><td><center><b>No.</b></center></td><td><center><b>Quiz</b></center></td><td><center><b>Pertanyaan terjawab</b></center></td><td><center><b>Jawaban Benar</b></center></td><td><center><b>Jawaban Salah<b></center></td><td><center><b>Nilai</b></center></td>';
                        $c=0;
                        while($row=mysqli_fetch_array($q) )
                        {
                        $eid=$row['eid'];
                        $s=$row['score'];
                        $w=$row['wrong'];
                        $r=$row['sahi'];
                        $qa=$row['level'];
                        $q23=mysqli_query($con,"SELECT title FROM quiz WHERE  eid='$eid' " )or die('Error208');

                        while($row=mysqli_fetch_array($q23) )
                        {  $title=$row['title'];  }
                        $c++;
                        echo '<tr><td><center>'.$c.'</center></td><td><center>'.$title.'</center></td><td><center>'.$qa.'</center></td><td><center>'.$r.'</center></td><td><center>'.$w.'</center></td><td><center>'.$s.'</center></td></tr>';
                        }
                        echo'</table></div>';
                    }

                    if(@$_GET['q']== 3) 
                    {
                        $q=mysqli_query($con,"SELECT * FROM rank ORDER BY score DESC " )or die('Error223');
                        echo  '<div class="panel title"><div class="table-responsive">
                        <table class="table table-striped title1" >
                        <tr style="color:red"><td><center><b>Saat</b></center></td><td><center><b>ini</b></center></td><td><center><b>Belum</b></center></td><td><center><b>berfungsi</b></center></td></tr>';
                        $c=0;

                        while($row=mysqli_fetch_array($q) )
                        {
                            $e=$row['NIM'];
                            $s=$row['score'];
                            $q12=mysqli_query($con,"SELECT * FROM user WHERE NIM='$e' " )or die('Error231');
                            while($row=mysqli_fetch_array($q12) )
                            {
                                $name=$row['name'];
                            }
                            $c++;
                            echo '<tr><td style="color:black"><center><b>'.$c.'</b></center></td><td><center>'.$name.'</center></td><td><center>'.$e.'</center></td><td><center>'.$s.'</center></td></tr>';
                        }
                        echo '</table></div></div>';
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
