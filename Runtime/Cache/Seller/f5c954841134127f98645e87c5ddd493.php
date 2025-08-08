<?php if (!defined('THINK_PATH')) exit();?><!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <?php $shoname_name = D('Home/Front')->get_config_by_name('shoname'); ?>
  <title><?php echo $shoname; ?></title>
  <link rel="shortcut icon" href="" />
        
  <meta name="renderer" content="webkit">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0">

  <link rel="stylesheet" href="/layuiadmin/style/admin.css" media="all">
 
<!-- 让IE8/9支持媒体查询，从而兼容栅格 -->
<!--[if lt IE 9]>
  <script src="https://cdn.staticfile.org/html5shiv/r29/html5.min.js"></script>
  <script src="https://cdn.staticfile.org/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->  

<link href="./resource/css/bootstrap.min.css?v=201903260001" rel="stylesheet">
<link href="./resource/css/common.css?v=201903260001" rel="stylesheet">
<script type="text/javascript">
  window.sysinfo = {
  <?php if (!empty($_W['uniacid']) ){ ?>'uniacid': '<?php echo ($_W['uniacid']); ?>',<?php } ?>
  
  <?php if( !empty($_W['acid']) ){ ?>'acid': '<?php echo ($_W['acid']); ?>',<?php } ?>
  
  <?php if (!empty($_W['openid']) ) { ?>'openid': '<?php echo ($_W['openid']); ?>',<?php } ?>
  
  <?php if( !empty($_W['uid']) ) { ?>'uid': '<?php echo ($_W['uid']); ?>',<?php } ?>
  
  'isfounder': <?php if (!empty($_W['isfounder']) ) { ?>1<?php  }else{ ?>0<?php } ?>,
  
  'siteroot': '<?php echo ($_W['siteroot']); ?>',
    'siteurl': '<?php echo ($_W['siteurl']); ?>',
    'attachurl': '<?php echo ($_W['attachurl']); ?>',
    'attachurl_local': '<?php echo ($_W['attachurl_local']); ?>',
    'attachurl_remote': '<?php echo ($_W['attachurl_remote']); ?>',
    'module' : {'url' : '<?php if( defined('MODULE_URL') ) { ?>{MODULE_URL}<?php } ?>', 'name' : '<?php if (defined('IN_MODULE') ) { ?>{IN_MODULE}<?php } ?>'},
    'cookie' : {'pre': ''},
    'account' : <?php echo json_encode($_W['account']);?>,
  };
</script>

<script type="text/javascript" src="./resource/js/lib/jquery-1.11.1.min.js"></script>
<script type="text/javascript" src="./resource/js/lib/bootstrap.min.js"></script>
<script type="text/javascript" src="./resource/js/app/util.js?v=201903260001"></script>
<script type="text/javascript" src="./resource/js/app/common.min.js?v=201903260001"></script>
<script type="text/javascript" src="./resource/js/require.js?v=201903260001"></script>
<script type="text/javascript" src="./resource/js/lib/jquery.nice-select.js?v=201903260001"></script>
<link rel="stylesheet" href="/layuiadmin/layui/css/layui.css" media="all">
<link href="/static/css/snailfish.css" rel="stylesheet">
  <link href="/static/css/szyV6.css" rel="stylesheet">
</head>
<body layadmin-themealias="default">

<div class="layui-fluid">
  <div class="layui-card">
    <div class="layui-card-body" style="padding:15px;">

      <div class="layui-card">
        <div class="layui-card-header ">
          <span class="ns-card-title">应用工具</span>
        </div>
        <div class="layui-card-body">
          <div class="layui-row">
            <?php foreach( $app_arr as $key => $val ){ ?>
            <a class="layui-col-md3 szy-div-wrap" href="<?php echo $val['url']; ?>">
              <div class="szy-item-block">
                <div class="szy-item-pic">
                  <img src="<?php echo $val['icon']; ?>">
                </div>
                <div class="szy-item-con">
                  <div class="szy-item-content-title"><?php echo $val['title']; ?></div>
                  <p class="szy-item-content-desc szy-line-hiding" title="<?php echo $val['desc']; ?>"><?php echo $val['desc']; ?></p>
                </div>
              </div>
            </a>
            <?php } ?>

          </div>
        </div>

      </div>


    </div>
  </div>
</div>

<script src="/layuiadmin/layui/layui.js"></script>

<script>
  layui.config({
    base: '/layuiadmin/' //静态资源所在路径
  }).extend({
    index: 'lib/index' //主入口模块
  }).use('index');
</script>

<script>
//由于模块都一次性加载，因此不用执行 layui.use() 来加载对应模块，直接使用即可：
var layer = layui.layer;
var $;

layui.use(['jquery', 'layer','form'], function(){ 
  $ = layui.$;
  var form = layui.form;
  

})

</script>  
</body>
</html>