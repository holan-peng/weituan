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
<!-- 菜单组件 begin-->
<div class="layadmin-tabsbody-item layui-show sub-nav-show">
	<div class="sub-nav" style="width:125px">
		<div class="nav-new wb-subnav  layui-this">
			<div class="subnav-scene" style="font-size: 14px">
				<?php echo ($menu['title']); ?>
			</div>
			<?php foreach($menu['items'] as $sub_menu){ ?>
			<?php if( !empty($sub_menu['items']) ){ ?>

			<div class="menu-header active">
				<div class="menu-icon fa fa-caret-right layui-icon " style="color: #656161;">&#xe625;</div>
				<div style="font-size: 13px;color: #656161;"> <?php echo ($sub_menu['title']); ?></div>
			</div>
			<?php }else{ ?>
			<ul style="display:block;">
				<li <?php if($perm_url == $sub_menu['route']){ ?>class="active"<?php } ?> data-class="active">
				<a href="<?php echo U($sub_menu['route']);?>" style="display:block;cursor: pointer;font-size: 13px;color: #656161;"><?php echo ($sub_menu['title']); ?></a>
				</li>
			</ul>
			<?php } ?>

			<?php if( !empty($sub_menu['items']) ){ ?>
			<ul style="display: block;">
				<?php foreach($sub_menu['items'] as $third_sub_menu){ ?>
				<li class="" data-class="active">
					<a href="<?php echo U($third_sub_menu['route']);?>" style="display:block;cursor: pointer;"><cite style="font-size:12px;padding-left: 10px;" ><?php echo ($third_sub_menu['title']); ?></cite></a>
				</li>
				<?php } ?>
			</ul>
			<?php } ?>

			<?php } ?>

		</div>
	</div>
</div>
<!-- 菜单组件end -->

<div class="div-iframe">

  <div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card layadmin-header" style="display:block;">
        <div class="layui-breadcrumb" lay-filter="breadcrumb" style="visibility: visible;">
          <a href="<?php echo U('application/index');?>">应用</a><span lay-separator="">/</span>
          <a  href="<?php echo U('cashondelivery/config');?>"><cite>货到付款</cite></a><span lay-separator="">/</span>
          <a href="<?php echo U('cashondelivery/config');?>"><cite>设置</cite></a>
        </div>
      </div>
      <!--- 内容开始 -->
      <div class="layui-card-body" style="padding:15px;">
        <form action="" method="post" class="layui-form" lay-filter="component-layui-form-item" enctype="multipart/form-data" >
          <div class="layui-form-item">
            <label class="layui-form-label">商品支持货到付款</label>
            <div class="layui-input-block">
              <label class='radio-inline'>
                <input type='radio' lay-filter="isopen_cashondelivery" name='parameter[isopen_cashondelivery]' value='0' <?php if( empty($data) || $data['isopen_cashondelivery'] == 0 ){ ?>checked <?php } ?> title="关闭" />
              </label>
              <label class='radio-inline'>
                <input type='radio' lay-filter="isopen_cashondelivery" name='parameter[isopen_cashondelivery]' value='1' <?php if( !empty($data) && $data['isopen_cashondelivery'] == 1 ){ ?>checked <?php } ?> title="开启" />
              </label>
              <span class="help-block">
                开启后，商品支持“货到付款”支付方式  （平台拼团，接龙商品不参与，以及独立供应商的商品不支持“货到付款”结算方式）
              </span>
            </div>
          </div>
            <div class="layui-form-item">
                <label class="layui-form-label">商品配送方式限制</label>
                <div class="layui-input-block">
                    <input type="checkbox" lay-skin="primary" name="parameter[isopen_cashondelivery_communityhead]" class="form-control valid" <?php if( !empty($data) && $data['isopen_cashondelivery_communityhead'] == 1 ){ ?>checked<?php } ?> value="1" title="团长代收模式(包含：用户自提，团长配送)" />
                    <input type="checkbox" lay-skin="primary" name="parameter[isopen_cashondelivery_express]" class="form-control valid" <?php if( !empty($data) && $data['isopen_cashondelivery_express'] == 1 ){ ?>checked<?php } ?> value="1" title="快递配送" />
                    <input type="checkbox" lay-skin="primary" name="parameter[isopen_cashondelivery_localtown]" class="form-control valid" <?php if( !empty($data) && $data['isopen_cashondelivery_localtown'] == 1 ){ ?>checked<?php } ?> value="1" title="同城配送" />
                    <input type="checkbox" lay-skin="primary" name="parameter[isopen_cashondelivery_hexiao]" class="form-control valid" <?php if( !empty($data) && $data['isopen_cashondelivery_hexiao'] == 1 ){ ?>checked<?php } ?> value="1" title="到店核销" />
                    <span class="help-block">
                        勾选对应的配送方式，订单提交页对应的配送方式，用户可以选择“货到付款”的支付方式。
                    </span>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">“货到付款”收款码</label>
                <div class="layui-input-block">
                    <label class='radio-inline'>
                        <input type='radio' lay-filter="isopen_cashondelivery_code" name='parameter[isopen_cashondelivery_code]' value='0' <?php if( empty($data) || $data['isopen_cashondelivery_code'] == 0 ){ ?>checked <?php } ?> title="关闭" />
                    </label>
                    <label class='radio-inline'>
                        <input type='radio' lay-filter="isopen_cashondelivery_code" name='parameter[isopen_cashondelivery_code]' value='1' <?php if( !empty($data) && $data['isopen_cashondelivery_code'] == 1 ){ ?>checked <?php } ?> title="开启" />
                    </label>
                   <span class="help-block">
                     开启后，团长，配送员以及核销人员可以出示收款码给用户，用户可以扫码进行支付
                   </span>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">“货到付款”收款码</label>
                <div class="layui-input-block">
                    <?php echo tpl_form_field_image2('parameter[cashondelivery_code_img]',$data['cashondelivery_code_img']);?>
                    <span class="help-block">
                        团长核销人员，同城配送员以及核销人员在对“货到付款”订单操作的时候可以出示“收款码”进行现场收款
                    </span>
                </div>
            </div>
          <div class="layui-form-item">
            <label class="layui-form-label"> </label>
            <div class="layui-input-block">
              <input type="submit" value="提交" lay-submit lay-filter="formDemo" class="btn btn-primary"  />
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            </div>
          </div>
        </form>
      </div>
      <!--- 内容结束-->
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

  $('.sub-nav').css('height',  $(window).height() + 'px');

    form.on('radio(isopen_tradecomponts)', function(data){
        if ( data.value == 1 ) {
            $('#open_div').show();
        } else {
            $('#open_div').hide();
        }
    });

    //监听提交
    form.on('submit(formDemo)', function(data){
        var loadingIndex = layer.load(); // 加载中动画遮罩层（1）

        $.ajax({
            url: data.form.action,
            type: data.form.method,
            data: data.field,
            dataType:'json',
            success: function (info) {
                layer.close(loadingIndex); // 提交成功失败都需要关闭
                if(info.status == 0)
                {
                    layer.msg(info.result.message,{icon: 1,time: 2000});
                    can_sub = true;
                }else if(info.status == 1){
                    var go_url = location.href;
                    if( info.result.hasOwnProperty("url") )
                    {
                        go_url = info.result.url;
                    }

                    layer.msg('操作成功',{time: 1000,
                        end:function(){

                            location.href = go_url;
                        }
                    });
                    can_sub = true;
                }
            }
        });

        return false;
    });


})

</script>  
</body>
</html>