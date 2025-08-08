<?php if (!defined('THINK_PATH')) exit();?><!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<title>登录 - 商家管理系统</title>

	<meta name="description" content="User login page" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />

	<!-- basic styles -->

	<link href="./Themes/Seller/Public/css/bootstrap.min.css" rel="stylesheet" />
	<link rel="stylesheet" href="./Themes/Seller/Public/css/font-awesome.min.css" />

	<!--[if IE 7]>
		  <link rel="stylesheet" href="./Themes/Seller/Public/css/font-awesome-ie7.min.css" />
		<![endif]-->

	<!-- ace styles -->

	<link type="image/x-icon" href="/Common/image/ypci.jpg" rel="icon">
	<link type="image/x-icon" href="/Common/image/ypci.jpg" rel="bookmark">


	<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->

	<!--[if lt IE 9]>
		<script src="./Themes/Seller/Public/js/html5shiv.js"></script>
		<script src="./Themes/Seller/Public/js/respond.min.js"></script>
		<![endif]-->
	<style>
		body {
			background-image: url(./Themes/Seller/Public/img/backlogo.jpg);
			background-repeat: no-repeat;
			background-size: 100vw 100vh;
		}

		#user {
			position: absolute;
			border: none;
			width: 34%;
			right: 6%;
			top: 44%;
			background: transparent;
			box-shadow: none;
		}

		#pass {
			position: absolute;
			border: none;
			width: 34%;
			right: 6%;
			top: 66%;
			background: transparent;
			box-shadow: none;
		}

		button:hover {
			color: #fff;
			background-color: #658b37;
		}

		#sub-btn {
			outline: none;
			width: 28%;
			height: 4.5vh;
			border-radius: 3.5vh;
			background: #8DC54B;
			font-size: 2vh;
			color: #fff;
			position: absolute;
			bottom: 6%;
			right: 10%;

		}

		.main-box {
			width: 50%;
			height: 50%;
			position: absolute;
			left: 50%;
			top: 50%;
			transform: translateX(-50%) translateY(-50%);
		}
	</style>
</head>

<body>

	<div class="main-box">



		<form action="<?php echo U('login');?>" method="post">
			<input type="text" placeholder="请输入用户名或手机号" class="form-control" name="username" id="user">
			<input placeholder="密码" type="password" class="form-control" name="password" id="pass">
			<button type="submit" id="sub-btn" class="btn-block btn" data-reactid=".0.0.0.0.0.1:$0.1.2.2.0">登录</button>
		</form>
	</div>

	<!-- basic scripts -->


	<script src="/Common/js/jquery/jquery-2.0.3.min.js"></script>

	<!-- inline scripts related to this page -->

	<script>

		//表单提交

		$("form").submit(function () {
			var self = $(this);
			$.post(self.attr("action"), self.serialize(), success, "json");
			return false;

			function success(data) {
				if (data.status) {
					window.location.href = data.url;
				} else {
					alert(data.info)
					/* 
					self.find(".check-tips").text();
					$('.check-tips').fadeIn();
					setTimeout("$('.check-tips').fadeOut()", 3000)
					 */
				}
			}
		});


	</script>
</body>

</html>