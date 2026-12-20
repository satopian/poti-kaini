{{-- ********** お絵かきテンプレート **********
// このテンプレートは、以下のモード用テンプレートです
// ・お絵かきモード
// ・動画表示モード
// ・コンティニューモード
--}}
<!DOCTYPE html>

<html lang="ja">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
	@if($paint_mode)
	<meta name="robots" content="noindex,follow">
	@endif
	@if($continue_mode)
	<link rel="preload" as="script" href="lib/{{$jquery}}">
	<link rel="preload" as="script" href="{{$skindir}}js/basic_common.js?{{$ver}}">
	@endif
	<link rel="stylesheet" type="text/css" href="{{$skindir}}basic.css?{{$ver}}">
	<title>@if($paint_mode)お絵かきモード@endif @if($continue_mode)続きを描く@endif @if($pch_mode)動画表示モード@endif - {{$title}}</title>
	{{--
	// title…掲示板タイトル
	// charset…文字コード
	--}}
	@if($continue_mode)
	<style>
		/* index.cssを更新しない人がいるかもしれないためインラインでも記述 */
		#span_cont_paint_same_thread {
			display: none;
		}
	</style>
	@endif
	@if($paint_mode)
	<style>
		body {
			overscroll-behavior-x: none !important;
		}

		div#chickenpaint-parent,
		div.appstage {
			letter-spacing: initial;
			word-break: initial;
			overflow-wrap: initial;
		}

		a {
			text-decoration-skip-ink: initial;
		}
	</style>
	@endif
	@if($chickenpaint)
	<style>
		li {
			margin: 0 0 0 1em;
		}

		:not(input),
		div#chickenpaint-parent :not(input) {
			-moz-user-select: none;
			-webkit-user-select: none;
			-ms-user-select: none;
			user-select: none;
		}
	</style>
	<script nonce="{{$csp_nonce}}">
		document.addEventListener('DOMContentLoaded',function(){
		document.addEventListener('dblclick', function(e){ e.preventDefault()}, { passive: false });
		const chicken=document.querySelector('#chickenpaint-parent');
		chicken.addEventListener('contextmenu', function(e){
			e.preventDefault();
			e.stopPropagation();
		}, { passive: false });
	});
	</script>

	<script src="chickenpaint/js/chickenpaint.min.js?{{$parameter_day}}&{{$ver}}"></script>

	<link rel="stylesheet" href="chickenpaint/css/chickenpaint.css?{{$parameter_day}}&{{$ver}}">

	@else
	<!-- NEOを使う -->
	<script nonce="{{$csp_nonce}}">
		document.paintBBSCallback = function (str) {
		console.log('paintBBSCallback', str)
		if (str == 'check') {
			return true;
		} else {
			return;
		}
		}
	</script>
	@if($useneo)
	<link rel="stylesheet" href="./lib/pickr/themes/monolith.min.css?{{$parameter_day}}&{{$ver}}"/>
	<script src="./lib/pickr/pickr.min.js?{{$parameter_day}}&{{$ver}}"></script>
	<link rel="stylesheet" href="neo.css?{{$parameter_day}}&{{$ver}}">
	<script src="neo.js?{{$parameter_day}}&{{$ver}}"></script>
	<script nonce="{{$csp_nonce}}">
		Neo.handleExit=()=>{
	@if($rep)
    // 画像差し換えに必要なフォームデータをセット
    const formData = new FormData();
    formData.append("mode", "picrep"); 
    formData.append("no", "{{$no}}"); 
    formData.append("pwd", "{{$pwd}}"); 
    formData.append("repcode", "{{$repcode}}");

    // 画像差し換え

	fetch("{{$self}}", {
        method: 'POST',
		mode: 'same-origin',
		headers: {
			'X-Requested-With': 'PaintBBS'
			,
		},
       body: formData
    })
    .then(response => {
// console.log("response",response);
		if (response.ok) {

			if (response.redirected) {
				return window.location.href = response.url;
			}
			response.text().then((text) => {
				 //console.log(text);
				if (text.startsWith("error\n")) {
					console.log(text);
					return window.location.href = "?mode=piccom&stime={{$stime}}";
				}
			})
        }
    })
    .catch(error => {
        console.error('There was a problem with the fetch operation:', error);
		return window.location.href = "?mode=piccom&stime={{$stime}}";
    });
	@else
	return window.location.href = "?mode=piccom&stime={{$stime}}";
	@endif
	}
	</script>
	<style>
		.nts_radiowrap{
			display: inline-block;
		}
		.stabilizer_label{
			margin:0 6px;
		}
		select:focus {
			outline: none;
		}
	</style>
	@endif
	@if($paint_mode)
	@if(!$chickenpaint)
	<style>
		button#neo-appletfit{
			color: #222;
			background-color: #fffeff;
			border: 1px solid #686868;
			margin: 0 0 0 6px;
		}
	</style>
		{{-- 動的PaletteのColorPicker --}}
	<style>
.palette_gradation{margin:6px 0 0 12px;padding:3px}.palette input,.palette_gradation input{color:#222;background-color:#fffeff;border:1px solid #686868}.palette_gradation .gradationColorInputText {width: 65px;}.palette_gradation .gradationColorInputColorPicker {border: 0;width: 30px;height: 19px; padding: 0;background-color: transparent;cursor: pointer;vertical-align:middle;}
.palette_hr{border:none;margin:3px;}.palette_desc{font-family:Impact,Arial;font-size:14px;vertical-align: middle;}.palette_select{margin:2px 0;max-width: 100%;min-width: 130px;}
.pickr {
    display: inline-block;
		margin-top:2px;
}
.pickr .pcr-button{
border: 1px solid #676669;
width: 35px;
height: 22px;
vertical-align: middle;
}
.pickr button:focus {
  box-shadow: none;
}

/* セットした色を即座に反映 */
.pickr .pcr-button::after {
  transition: none;
}
/* 色相スライダの操作でリロードのジェスチャになるのを防止 */
.pcr-app.visible{
	touch-action: none;
}
/* grab */
.pcr-app .pcr-selection .pcr-color-palette,
.pcr-app .pcr-selection .pcr-color-chooser,
.pcr-app .pcr-selection .pcr-color-opacity {
  cursor: default;
}

/* grabbing（ドラッグ中） */
.pcr-app .pcr-selection .pcr-color-palette:active,
.pcr-app .pcr-selection .pcr-color-chooser:active,
.pcr-app .pcr-selection .pcr-color-opacity:active {
  cursor: default;
}
</style>
	<script src="{{$skindir}}js/visibility-change-title-rewrite.js?{{$ver}}"></script>
	<script nonce="{{$csp_nonce}}">
		//Firefoxのメニューバーが開閉するのため、Altキーのデフォルトの処理をキャンセル
		document.addEventListener('keyup', function(e) {//しぃペインター NEO共通
			// e.key を利用して特定のキーのアップイベントを検知する
			if (e.key.toLowerCase() === 'alt') {
				e.preventDefault(); // Alt キーのデフォルトの動作をキャンセル
			}
		});
		document.addEventListener('DOMContentLoaded',()=>{
			document.addEventListener('dblclick', (e)=>{ e.preventDefault()}, { passive: false });
			document.querySelector('.pickr')?.addEventListener('contextmenu', (e)=>{ e.preventDefault()}, { passive: false });	
		});
</script>
	
	@endif
	@endif
	@if($pch_mode and $type_neo)
	<link rel="stylesheet" href="neo.css?{{$parameter_day}}&{{$ver}}">
	<script src="neo.js?{{$parameter_day}}&{{$ver}}"></script>
	@endif
	@if(($paint_mode and !$useneo) or ($pch_mode and !$type_neo))
	<!-- Javaが使えるかどうか判定 -->
	<script nonce="{{$csp_nonce}}">
		document.addEventListener("DOMContentLoaded", function() {
			var jEnabled = navigator.javaEnabled();
			if(!jEnabled){
				var sN = document.createElement("script");
				sN.src = "{{$cheerpj_url}}";
				sN.integrity="{{$cheerpj_hash}}";
				sN.crossOrigin="anonymous";
				var s0 = document.getElementsByTagName("script")[0];
				s0.parentNode.insertBefore(sN, s0);
				sN.addEventListener("load", function(){ cheerpjInit({!!htmlspecialchars($cheerpj_preload,ENT_NOQUOTES)!!}); }, false);
			}
		});
	</script>
	@endif
	@endif
	<style id="for_mobile"></style>

</head>

<body>
	<header>
		@if($paint_mode)
		@if(!$chickenpaint)
		<h1 style="max-width:calc({{$w}}px + 176px)" id="bbs_title">お絵かきモード - <span
				class="title_name_wrap">{{$title}}</span></h1>
		@endif

		@else
		<h1 id="bbs_title">@if($continue_mode) 続きを描く@endif @if($pch_mode) 動画表示モード@endif - <span
				class="title_name_wrap">{{$title}}</span></h1>@endif
		{{-- お絵かきモード --}}
		{{--
		// 【お絵かき(通常/続き)】
		//
		// paint_mode…お絵かきモードのとき true が入る
		// home…ホームページURL
		// self…POTI-boardのスクリプト名
		// self2…入口(TOP)ページのURL
		// palettes…パレット配列データ
		// paintbbs…PaintBBSを選択したとき true が入る
		// normal…しぃペインターを選択したとき true が入る
		// pro…しぃペインターProを選択したとき true が入る
		// w…アプレット領域サイズ(横)
		// h…アプレット領域サイズ(縦)
		// layer_count…レイヤー数(しぃペインター)
		// quality…クオリティ値(しぃペインター)
		// picw…キャンバスサイズ(横)
		// pich…キャンバスサイズ(縦)
		// image_jpeg…JPEG保存を許可してるなら true が入る(AUTO or JPEG)
		// image_size…JPEG変換(AUTO)もしくは減色処理(PNG)の判定値(KB)
		// compress_level…PNGの減色率とJPEGの圧縮率
		// undo…アンドゥの回数
		// undo_in_mg…アンドゥを幾つにまとめて保存しておくか
		// mode…投稿モード指示
		// stime…描画開始時間(UNIXタイムスタンプ)
		// anime…動画記録ONなら true が入る
		// pchfile…動画ファイル名(動画から続きを描く場合)
		// imgfile…画像ファイル名(画像から続きを描く場合)
		// usercode…ユーザーコード(投稿者認識用)
		// palsize…パレット総数
		// dynp…パレットの名前配列データ
		// applet…しぃペインターを使用するとき true が入る
		// usepbbs…しぃペインターとPaintBBSの両方を使用するとき true が入る
		// palette…パレット選択用データ(selectタグ用option配列)
		// newpaint…新規お絵かきのとき true が入る(コンティニューは false)
		// savetypes…保存タイプ選択用データ(selectタグ用option配列)
		// animeform…動画記録出来るときに true が入る(画像から続きを描く場合は false)
		// qualitys…クオリティ値選択用データ(selectタグ用option配列)
		// resno…レス時の親記事No
		// no…記事No(コンティニュー)
		// pch…動画ファイル名(コンティニュー)
		// ctype…動画からの続きか、画像からの続きか(コンティニュー)
		// type…差し換えか、新規投稿か(コンティニュー)
		// pwd…記事Pass(コンティニュー)
		// ext…画像拡張子(コンティニュー)
		--}}
		@if($paint_mode)
		@if($chickenpaint)
	</header>

		<div id="chickenpaint-parent"></div>
		<p></p>

	<script nonce="{{$csp_nonce}}">
	document.addEventListener("DOMContentLoaded", function() {
		new ChickenPaint({
		uiElem: document.getElementById("chickenpaint-parent"),
		canvasWidth: {{$picw}},
		canvasHeight: {{$pich}},

		@if($imgfile) loadImageUrl: "{{$imgfile}}",@endif
		@if($img_chi) loadChibiFileUrl: "{{$img_chi}}",@endif
		@if($img_aco ?? '') loadSwatchesUrl: "{{$img_aco}}",@endif

		saveUrl: "?mode=saveimage&tool=chi&usercode={!!$usercode!!}",
		postUrl: "?mode={!!$mode!!}&stime={{$stime}}",
		exitUrl: "?mode={!!$mode!!}&stime={{$stime}}",

		allowDownload: true,
		resourcesRoot: "chickenpaint/",
		disableBootstrapAPI: true,
		fullScreenMode: "force",
		post_max_size: {{$max_pch}}
		});
	});

	window.handleExit=()=>{
	@if($rep)
    // 画像差し換えに必要なフォームデータをセット
    const formData = new FormData();
    formData.append("mode", "picrep"); 
    formData.append("no", "{{$no}}"); 
    formData.append("pwd", "{{$pwd}}"); 
		formData.append("repcode", "{{$repcode}}");

    // 画像差し換え

	fetch("{{$self}}", {
        method: 'POST',
		mode: 'same-origin',
		headers: {
			'X-Requested-With': 'chickenpaint'
			,
		},
       body: formData
    })
    .then(response => {
// console.log("response",response);
		if (response.ok) {

			if (response.redirected) {
				return window.location.href = response.url;
			}
			response.text().then((text) => {
				 //console.log(text);
				if (text.startsWith("error\n")) {
						console.log(text);
						return window.location.href = "?mode=piccom&stime={{$stime}}";
					}
			})
        }
    })
    .catch(error => {
        console.error('There was a problem with the fetch operation:', error);
		return window.location.href = "?mode=piccom&stime={{$stime}}";
    });
	@else
	return window.location.href = "?mode=piccom&stime={{$stime}}";
	@endif
	}
		</script>


		@else

		<nav>
			<div style="max-width:calc({{$w}}px + 176px);min-width:max-content" id="self2"> [<a href="{{$self2}}">もどる</a>]
				@if($useneo)
				<span class="nts_radiowrap" id="neo-tool-side">ツールを
					<input type="radio" name="1" id="1" data-value="true" class="nts_radio"><label class="ntslabel"
						for="1">左へ</label>
					<input type="radio" name="1" id="2" data-value="false"  checked="checked"
						class="nts_radio"><label class="ntslabel" for="2">右へ</label>
				</span>
				<span class="nts_radiowrap"><span class="stabilizer_label">手ぶれ補正</span>
					<select id="stabilize-level">
						<option value="0">0</option>
						<option value="1" selected>1</option>
						<option value="2">2</option>
						<option value="3">3</option>
						<option value="4">4</option>
						<option value="5">5</option>
					</select>
				</span>
				@endif
				<button class="button" type="button" id="neo-appletfit">フィット</button>
			</div>
		</nav>
	</header>
	<!--動的パレットスクリプト ここから-->
	<script nonce="{{$csp_nonce}}">
		"use strict";
//	BBS Note 動的パレット＆マトリクス 2003/06/22
//	(C) のらネコ WonderCatStudio http://wondercatstudio.com/
var DynamicColor=1,Palettes=[];
// パレット配列作成
@if($palettes) 
{!!htmlspecialchars($palettes,ENT_NOQUOTES)!!}
@endif
function setPalette(){var a=document.forms.namedItem("Palette");if(a&&(a=a.elements.namedItem("select"),a instanceof HTMLSelectElement)){document.paintbbs.setColors(Palettes[a.selectedIndex]);a=document.forms.namedItem("grad");var b=a?.elements.namedItem("view");a&&b instanceof HTMLInputElement&&b.checked&&GetPalette()}}async function PaletteSave(){Palettes[0]=String(await document.paintbbs.getColors())}var cutomP=0;
async function PaletteNew(){var a=String(await document.paintbbs.getColors()),b=document.forms.namedItem("Palette");b&&(b=b.elements.namedItem("select"),b instanceof HTMLSelectElement&&(Palettes[b.length]=a,cutomP++,a=prompt("\u30d1\u30ec\u30c3\u30c8\u540d","\u30d1\u30ec\u30c3\u30c8 "+cutomP),a==null||a==""?cutomP--:(b.options[b.length]=new Option(a),30>b.length&&(b.size=b.length),PaletteListSetColor())))}
async function PaletteRenew(){var a=document,b=document.forms.namedItem("Palette");b&&(b=b.elements.namedItem("select"),b instanceof HTMLSelectElement&&(Palettes[Number(b.selectedIndex)]=String(await a.paintbbs.getColors()),PaletteListSetColor()))}
function PaletteDel(){var a=Palettes.length,b=document.forms.namedItem("Palette");if(b&&(b=b.elements.namedItem("select"),b instanceof HTMLSelectElement)){var c=b.selectedIndex;if(c!=-1&&confirm("\u300c"+b.options[c].text+"\u300d\u3092\u524a\u9664\u3057\u3066\u3088\u308d\u3057\u3044\u3067\u3059\u304b\uff1f")){for(b.remove(c);a>c;)Palettes[c]=Palettes[c+1],c++;30>b.length&&(b.size=b.length)}}}
async function P_Effect(a){a=parseInt(a);var b,c=1;a==255&&(c=-1);var e=document.paintbbs,d=String(await e.getColors()).split("\n"),f=d.length,h="";for(b=0;f>b;b++){let g=a+parseInt("0x"+d[b].substring(1,3))*c,k=a+parseInt("0x"+d[b].substring(3,5))*c,l=a+parseInt("0x"+d[b].substring(5,7))*c;g>255?g=255:0>g&&(g=0);k>255?k=255:0>k&&(k=0);l>255?l=255:0>l&&(l=0);h+="#"+Hex(g)+Hex(k)+Hex(l)+"\n"}e.setColors(h);PaletteListSetColor()}
async function PaletteMatrixGet(){var a=Palettes.length,b=document.forms.namedItem("Palette");if(b){var c=b.elements.namedItem("select");if(c instanceof HTMLSelectElement){var e=b.elements.namedItem("m_m");e=e instanceof HTMLSelectElement?e.selectedIndex:null;if((b=b.elements.namedItem("setr"))&&b instanceof HTMLTextAreaElement){switch(e){default:b.value="";let d=e=0;for(;a>e;)c.options[e]!=null&&(b.value=b.value+"\n!"+c.options[e].text+"\n"+Palettes[e],d++),e++;alert("\u30d1\u30ec\u30c3\u30c8\u6570\uff1a"+
d+"\n\u30d1\u30ec\u30c3\u30c8\u30de\u30c8\u30ea\u30af\u30b9\u3092\u53d6\u5f97\u3057\u307e\u3057\u305f");break;case 1:b.value="!Palette\n"+String(await document.paintbbs.getColors()),alert("\u73fe\u5728\u4f7f\u7528\u3055\u308c\u3066\u3044\u308b\u30d1\u30ec\u30c3\u30c8\u60c5\u5831\u3092\u53d6\u5f97\u3057\u307e\u3057\u305f")}b.value=b.value.trim()+"\n!Matrix"}}}}
function PalleteMatrixSet(){var a=document.forms.namedItem("Palette");if(a){var b=a.elements.namedItem("m_m");b=b instanceof HTMLSelectElement?b.selectedIndex:null;a=a.elements.namedItem("select");if(a instanceof HTMLSelectElement){switch(b){default:b=confirm("\u30d1\u30ec\u30c3\u30c8\u30de\u30c8\u30ea\u30af\u30b9\u3092\u30bb\u30c3\u30c8\u3057\u307e\u3059\u3002\n\u73fe\u5728\u306e\u5168\u30d1\u30ec\u30c3\u30c8\u60c5\u5831\u306f\u5931\u308f\u308c\u307e\u3059\u304c\u3088\u308d\u3057\u3044\u3067\u3059\u304b\uff1f");
break;case 1:b=confirm("\u30d1\u30ec\u30c3\u30c8\u30de\u30c8\u30ea\u30af\u30b9\u3092\u30bb\u30c3\u30c8\u3057\u307e\u3059\u3002\n\u73fe\u5728\u4f7f\u7528\u3057\u3066\u3044\u308b\u30d1\u30ec\u30c3\u30c8\u3068\u7f6e\u304d\u63db\u3048\u307e\u3059\u304c\u3088\u308d\u3057\u3044\u3067\u3059\u304b\uff1f");break;case 2:b=confirm("\u30d1\u30ec\u30c3\u30c8\u30de\u30c8\u30ea\u30af\u30b9\u3092\u30bb\u30c3\u30c8\u3057\u307e\u3059\u3002\n\u73fe\u5728\u306e\u30d1\u30ec\u30c3\u30c8\u60c5\u5831\u306b\u8ffd\u52a0\u3057\u307e\u3059\u304c\u3088\u308d\u3057\u3044\u3067\u3059\u304b\uff1f")}b&&
(PaletteSet(),a.size=a.length<30?a.length:30,DynamicColor&&PaletteListSetColor())}}}
function PalleteMatrixHelp(){alert("\u2605PALETTE MATRIX\n\u30d1\u30ec\u30c3\u30c8\u30de\u30c8\u30ea\u30af\u30b9\u3068\u306f\u30d1\u30ec\u30c3\u30c8\u60c5\u5831\u3092\u5217\u6319\u3057\u305f\u30c6\u30ad\u30b9\u30c8\u3092\u7528\u3044\u308b\u4e8b\u306b\u3088\u308a\n\u81ea\u7531\u306a\u30d1\u30ec\u30c3\u30c8\u8a2d\u5b9a\u3092\u4f7f\u7528\u3059\u308b\u4e8b\u304c\u51fa\u6765\u307e\u3059\u3002\n\n\u25a1\u30de\u30c8\u30ea\u30af\u30b9\u306e\u53d6\u5f97\n1)\u300c\u53d6\u5f97\u300d\u30dc\u30bf\u30f3\u3088\u308a\u30d1\u30ec\u30c3\u30c8\u30de\u30c8\u30ea\u30af\u30b9\u3092\u53d6\u5f97\u3057\u307e\u3059\u3002\n2)\u53d6\u5f97\u3055\u308c\u305f\u60c5\u5831\u304c\u4e0b\u306e\u30c6\u30ad\u30b9\u30c8\u30a8\u30ea\u30a2\u306b\u51fa\u307e\u3059\u3001\u3053\u308c\u3092\u5168\u3066\u30b3\u30d4\u30fc\u3057\u307e\u3059\u3002\n3)\u3053\u306e\u30de\u30c8\u30ea\u30af\u30b9\u60c5\u5831\u3092\u30c6\u30ad\u30b9\u30c8\u3068\u3057\u3066\u30d5\u30a1\u30a4\u30eb\u306b\u4fdd\u5b58\u3057\u3066\u304a\u304f\u306a\u308a\u3057\u307e\u3057\u3087\u3046\u3002\n\n\u25a1\u30de\u30c8\u30ea\u30af\u30b9\u306e\u30bb\u30c3\u30c8\n1\uff09\u30b3\u30d4\u30fc\u3057\u305f\u30de\u30c8\u30ea\u30af\u30b9\u3092\u4e0b\u306e\u30c6\u30ad\u30b9\u30c8\u30a8\u30ea\u30a2\u306b\u8cbc\u308a\u4ed8\u3051(\u30da\u30fc\u30b9\u30c8)\u3057\u307e\u3059\u3002\n2)\u30d5\u30a1\u30a4\u30eb\u306b\u4fdd\u5b58\u3057\u3066\u3042\u308b\u5834\u5408\u306f\u3001\u305d\u308c\u3092\u30b3\u30d4\u30fc\u3057\u8cbc\u308a\u4ed8\u3051\u307e\u3059\u3002\n3)\u300c\u30bb\u30c3\u30c8\u300d\u30dc\u30bf\u30f3\u3092\u62bc\u305b\u3070\u4fdd\u5b58\u3055\u308c\u305f\u30d1\u30ec\u30c3\u30c8\u304c\u4f7f\u7528\u3067\u304d\u307e\u3059\u3002\n\n\u4f59\u5206\u306a\u60c5\u5831\u304c\u3042\u308b\u3068\u30d1\u30ec\u30c3\u30c8\u304c\u6b63\u3057\u304f\u30bb\u30c3\u30c8\u3055\u308c\u307e\u305b\u3093\u306e\u3067\u3054\u6ce8\u610f\u4e0b\u3055\u3044\u3002")}
function PaletteSet(){var a=document.forms.namedItem("Palette");if(a){var b=a.elements.namedItem("setr");b=b instanceof HTMLTextAreaElement?b.value:null;var c=a.elements.namedItem("select");if(c instanceof HTMLSelectElement){a=a.elements.namedItem("m_m");var e=a instanceof HTMLSelectElement?a.selectedIndex:null;a=b?.length;if(!b||!a||a<1)alert("\u30de\u30c8\u30ea\u30af\u30b9\u60c5\u5831\u304c\u3042\u308a\u307e\u305b\u3093\u3002");else{var d;switch(e){default:for(d=c.length;d>0;)d--,c.remove(d);case 2:e=
c.options.length;d=b.indexOf("!",0)+1;if(d==0)return;for(;d<a;){var f=b.indexOf("\n#",d);if(f==-1)return;let g=b.substring(d,f+1);d=b.indexOf("!",f);if(d==-1)return;var h=b.substring(f+1,d+-1);g!="Palette"?(e>=0&&(c.options[e]=new Option(g)),Palettes[e]=h,e++):document.paintbbs.setColors(h);d+=1}break;case 1:d=b.indexOf("!",0)+1;if(d==0)return;f=b.indexOf("\n#",d);d=b.indexOf("!",f);f>=0&&(h=b.substring(f+1,d-1));document.paintbbs.setColors(h)}PaletteListSetColor()}}}}
function PaletteListSetColor(){var a=document.forms.namedItem("Palette");if(a){var b=a.elements.namedItem("select");if(b instanceof HTMLSelectElement)for(a=1;b.options.length>a;a++){let c=Palettes[a].split("\n");b.options[a].style.background=c[4];b.options[a].style.color=GetBright(c[4])}}}function GetBright(a){var b=parseInt("0x"+a.substring(1,3)),c=parseInt("0x"+a.substring(3,5));a=parseInt("0x"+a.substring(5,7));return 128>(b>=c?b>=a?b:a:c>=a?c:a)?"#FFFFFF":"#000000"}
function Chenge_(){var a=document.forms.namedItem("grad");if(a){var b=a.elements.namedItem("pst");a=a.elements.namedItem("ped");a=a instanceof HTMLInputElement?a.value:null;isNaN(parseInt("0x"+(b instanceof HTMLInputElement?b.value:null)))||isNaN(parseInt("0x"+a))}}
function colorPickerChange(){var a=document.forms.namedItem("grad");if(a){var b=a.elements.namedItem("colorPickerPst"),c=b instanceof HTMLInputElement?b.value.slice(1).toLocaleUpperCase():null,e=a.elements.namedItem("pst");b=a.elements.namedItem("ped");c&&e instanceof HTMLInputElement&&(e.value=c);a=a.elements.namedItem("colorPickerPed");(a=a instanceof HTMLInputElement?a.value.slice(1).toLocaleUpperCase():null)&&b instanceof HTMLInputElement&&(b.value=a)}}
function ChengeGrad(){var a=document.forms.namedItem("grad");if(a){var b=a.elements.namedItem("pst");b=b instanceof HTMLInputElement?b.value:null;a=a.elements.namedItem("ped");var c=a instanceof HTMLInputElement?a.value:null;if(b!==null&&c!==null){Chenge_();var e=parseInt("0x"+b.substring(0,2)),d=parseInt("0x"+b.substring(2,4)),f=parseInt("0x"+b.substring(4,6));b=Math.trunc((e-parseInt("0x"+c.substring(0,2)))/15);a=Math.trunc((d-parseInt("0x"+c.substring(2,4)))/15);c=Math.trunc((f-parseInt("0x"+c.substring(4,
6)))/15);isNaN(b)&&(b=1);isNaN(a)&&(a=1);isNaN(c)&&(c=1);var h="",g;for(g=0;14>g;g++,e-=b,d-=a,f-=c){if(e>255||0>e)b*=-1,e-=b;if(d>255||0>d)a*=-1,d-=a;if(f>255||0>f)c*=-1,d-=c;h+="#"+Hex(e)+Hex(d)+Hex(f)+"\n"}document.paintbbs.setColors(h)}}}function Hex(a){a=Math.trunc(a);0>a&&(a*=-1);for(var b="",c;a>16;)c=a,a>16&&(a=Math.trunc(a/16),c-=a*16),c=Hex_(c),b=c+b;c=Hex_(a);for(b=c+b;2>b.length;)b="0"+b;return b}
function Hex_(a){isNaN(Number(a))?a="":a==10?a="A":a==11?a="B":a==12?a="C":a==13?a="D":a==14?a="E":a==15&&(a="F");return a}
async function GetPalette(){var a=String(await document.paintbbs.getColors());if(a!="null"&&a!=""){a=a.split("\n");var b=document.forms.namedItem("grad");if(b){var c=b.elements.namedItem("p_st");c=c instanceof HTMLSelectElement?c.selectedIndex:null;var e=b.elements.namedItem("p_ed");e=e instanceof HTMLSelectElement?e.selectedIndex:null;if(c!==null&&e!==null){var d=b.elements.namedItem("pst"),f=b.elements.namedItem("ped");d instanceof HTMLInputElement&&(d.value=a[c].substring(1,7));f instanceof HTMLInputElement&&
(f.value=a[e].substring(1,7));d=b.elements.namedItem("colorPickerPst");b=b.elements.namedItem("colorPickerPed");d instanceof HTMLInputElement&&b instanceof HTMLInputElement&&(d.value=a[c].substring(0,7),b.value=a[e].substring(0,7));GradSelC();PaletteListSetColor()}}}}
async function GradSelC(){var a=String(await document.paintbbs.getColors());if(a!="null"&&a!=""){a=a.split("\n");var b=document.forms.namedItem("grad");if(b){var c,e=a.length,d="";for(c=0;e>c;c++){var f=255+parseInt("0x"+a[c].substring(1,3))*-1;let h=255+parseInt("0x"+a[c].substring(3,5))*-1,g=255+parseInt("0x"+a[c].substring(5,7))*-1;f>255?f=255:0>f&&(f=0);h>255?h=255:0>h&&(h=0);g>255?g=255:0>g&&(g=0);d+="#"+Hex(f)+Hex(h)+Hex(g)+"\n"}d=d.split("\n");f=b.elements.namedItem("p_st");b=b.elements.namedItem("p_ed");
if(f instanceof HTMLSelectElement&&b instanceof HTMLSelectElement)for(c=0;e>c;c++)f.options[c].style.background=a[c],f.options[c].style.color=d[c],b.options[c].style.background=a[c],b.options[c].style.color=d[c]}}}function showHideLayer(){}document.addEventListener("DOMContentLoaded",()=>{typeof GradSelC==="function"&&document.paintbbs?.getColors&&GradSelC()});
</script>
	<!--動的パレットスクリプト ここまで-->
	<noscript>
		<h3>JavaScriptが有効でないため正常に動作致しません。</h3>
	</NOSCRIPT>
	<div class="appstage">
		<div class="app" style="width:{{$w}}px; height:auto">
			<!--applet～の～部分の詳しい事は、PaintBBS及びしぃペインターのReadmeを参照-->
			<!--PaintBBS個別設定-->
@if($useneo)
<div class="neo-applet-paintbbs" data-width="{{$w}}" data-height="{{$h}}"></div>
<script nonce="{{$csp_nonce}}">
Neo.params ={
	paintbbs:{
	neo_max_pch:{{$max_pch}},
	neo_send_with_formdata:true,
	neo_validate_exact_ok_text_in_response:true,
	neo_confirm_layer_info_notsaved:true,
	neo_confirm_unload:true,
	neo_show_right_button:true,
	neo_animation_skip:true,
	neo_disable_grid_touch_move:true,
	neo_enable_zoom_out:true,
	neo_disable_turn_original_glitch:true,
	neo_color_picker_id:"neo-colorPicker",
	send_header_count:true,
	send_header_timer:true,
	image_width:{{$picw}},
	image_height:{{$pich}},
	thumbnail_width:"100%",
	thumbnail_height:"100%",
	url_save:"{{$self}}?mode=saveimage&tool=neo",
	@if($pchfile)
		pch_file:"{{$pchfile}}",
	@endif
	@if($imgfile)
		image_canvas:"{{$imgfile}}",
	@endif
	@if($rep)
		url_exit: "{{$self}}?res={{$oyano}}&resid={{$no}}",
	@else
		url_exit:"{{$self}}?mode=piccom&stime={{$stime}}",
	@endif
	@if($anime)
		thumbnail_type:"animation",
	@endif
	send_header:"usercode={{$usercode}}&tool={{$tool}}&rep={{$rep}}&no={{$no}}",
	}
}
</script>
@endif

@if(!$useneo)
			@if($paintbbs)
			<applet code="pbbs.PaintBBS.class" archive="./PaintBBS.jar" name="paintbbs" width="{{$w}}" HEIGHT="{{$h}}" mayscript>
				@endif
				
				<!--しぃペインター個別設定-->
				@if($normal)
				<applet code="c.ShiPainter.class" archive="spainter_all.jar" name="paintbbs" WIDTH="{{$w}}" HEIGHT="{{$h}}"
					mayscript>
					<param name=dir_resource value="./">
					<param name="tt.zip" value="tt_def.zip">
					<param name="res.zip" value="res.zip">
					{{-- しぃペインターv1.05_9以前を使うなら res_normal.zip に変更 --}}
					<param name=tools value="normal">
					<param name=layer_count value="{{$layer_count}}">
					@if($quality)
					<param name=quality value="{{$quality}}">
					@endif
					@endif
					<!--しぃペインターPro個別設定-->
					@if($pro)
					<applet code="c.ShiPainter.class" archive="spainter_all.jar" name="paintbbs" width="{{$w}}" height="{{$h}}"
						mayscript>
						<param name=dir_resource value="./">
						<param name="tt.zip" value="tt_def.zip">
						<param name="res.zip" value="res.zip">
						<param name=tools value="pro">
						<param name=layer_count value="{{$layer_count}}">
						@if($quality)
						<param name=quality value="{{$quality}}">
						@endif
						@endif
						<!--共通設定(変更不可)-->
						<param name="send_header_count" value="true">
						<param name="send_header_timer" value="true">
						<param name="image_width" value="{{$picw}}">
						<param name="image_height" value="{{$pich}}">
						<param name="image_jpeg" value="{{$image_jpeg}}">
						<param name="image_size" value="{{$image_size}}">
						<param name="compress_level" value="{{$compress_level}}">
						<param name="undo" value="{{$undo}}">
						<param name="undo_in_mg" value="{{$undo_in_mg}}">
						<param name="poo" value="false">
						<param name="send_advance" value="true">
						<param name="tool_advance" value="true">
						<param name="thumbnail_width" value="100%">
						<param name="thumbnail_height" value="100%">
						
						{{-- しぃペインター --}}
						<param name="url_save" value="{{$self}}?mode=picpost">
						<param name="send_header"
							value="usercode={{$usercode}}&amp;tool={{$tool}}&amp;rep={{$rep}}&amp;no={{$no}}&amp;pwd={{$pwd}}">
							@if($rep)
							<param name="url_exit" value="{{$self}}?res={{$oyano}}&amp;resid={{$no}}">
							@else
						<param name="url_exit" value="{{$self}}?mode=piccom&amp;stime={{$stime}}">
						@endif
						@if($anime)
						<param name="thumbnail_type" value="animation">
						@endif
						@if($pchfile)
						<param name="pch_file" value="{{$pchfile}}">
						@endif
						@if($imgfile)
						<param name="image_canvas" value="{{$imgfile}}">
						@endif
						<!--共通設定(変更不可) ここまで-->
						<!--アプレットのカラー設定(変更可)-->
						<!--アプレットのカラー設定(変更可) ここまで-->
			</applet>
			@endif
		</div>
		<!--動的パレット制御関連-->
		<div class="palette_wrap">
			<div class="palette">
				<FORM name="Palette">
					<span class="palette_desc">PALETTE</span> <INPUT type="button" VALUE="一時保存" data-dn-palette-click="PaletteSave"><br>
					<select name="select" size="{{$palsize}}" data-dn-palette-change="setPalette" class="palette_select">
						<option>一時保存パレット</option>
						@if($dynp)
						@foreach ($dynp as $p)
						<option>{{$p}}</option>
						@endforeach

						@endif
						@endif
						@if($chickenpaint)
						@else

					</select><br>
					<INPUT type="button" VALUE="作成" data-dn-palette-click="PaletteNew">
					<INPUT type="button" VALUE="変更" data-dn-palette-click="PaletteRenew">
					<INPUT type="button" VALUE="削除" data-dn-palette-click="PaletteDel"><br>
					<INPUT type="button" VALUE="明＋" data-dn-palette-click="P_Effect" data-dn-palette-arg="10">
					<INPUT type="button" VALUE="明－" data-dn-palette-click="P_Effect" data-dn-palette-arg="-10">
					<INPUT type="button" VALUE="反転" data-dn-palette-click="P_Effect" data-dn-palette-arg="255">
					<hr class="palette_hr">
@if($useneo)
<div id="pickr-container"></div>
<span class="palette_desc">COLOR</span>
<script nonce="{{$csp_nonce}}">
// Pickrの初期化
const pickr = Pickr.create({
    el: "#pickr-container", 
    theme: 'monolith', // or 'monolith', or 'nano'
    comparison: false,
    position: 'top-start',
    components: {
        preview: true,
        opacity: false,
        hue: true,
        interaction: { input: true, save: false	 }
    }
});

let isUpdatingFromNeo = false;
// Pickrの change イベントを監視
pickr.on('change', (color, instance) => {
	 if (isUpdatingFromNeo) return;
    //Pickrから色を取得
    const hex = color.toHEXA().toString();
 Neo.setColor(hex);
});

document.addEventListener("neo:colorchange", (e) => {
    isUpdatingFromNeo = true;
    const currentH = pickr._color.h; // 現在のhueを保存
    pickr.setColor(e.detail.hex);
    if (pickr._color.v === 0 || pickr._color.s === 0) {
        pickr._color.h = currentH; // hueを復元
        pickr._components.hue.update(currentH / 360); // 色相スライダーを更新
    }
    isUpdatingFromNeo = false;
});
document.addEventListener("neo:fullscreenchange", (e) => {
	const pickr = document.querySelector(".pickr");
	if(pickr){
		if (e.detail.fullscreen) {
			pickr.style.position = 'fixed';
			pickr.style.top = '6px';
			pickr.style.right = '12px';
			pickr.style.zIndex = '99999';
		}else{
			pickr.style.position = '';
			pickr.style.top = '';
			pickr.style.right = '';
			pickr.style.zIndex = '';	
		}
	}
});

</script>
<hr class="palette_hr">
@endif
					<span class="palette_desc">MATRIX</span>
					<SELECT name="m_m">
						<option value="0">全体</option>
						<option value="1">現在</option>
						<option value="2">追加</option>
					</SELECT><br>
					<INPUT name="m_g" type="button" VALUE="取得" data-dn-palette-click="PaletteMatrixGet">
					<INPUT name="m_s" type="button" VALUE="セット" data-dn-palette-click="PalleteMatrixSet">
					<INPUT name="m_h" type="button" VALUE=" ? " data-dn-palette-click="PalleteMatrixHelp"><br>
					<TEXTAREA rows="1" name="setr" cols="13" data-dn-palette-mouseover="selectText"></TEXTAREA><br>
				</FORM>
			</div>
			<div class="palette_gradation">
				<FORM name="grad">
					<label class="palette_desc checkbox"><INPUT type="checkbox" name="view">GRADATION</label> <INPUT type="button" VALUE=" OK " data-dn-palette-click="ChengeGrad"><br>
					<SELECT name="p_st" data-dn-palette-change="GetPalette">
						<option>1</option>
						<option>2</option>
						<option>3</option>
						<option>4</option>
						<option>5</option>
						<option>6</option>
						<option>7</option>
						<option>8</option>
						<option>9</option>
						<option>10</option>
						<option>11</option>
						<option>12</option>
						<option>13</option>
						<option>14</option>
					</SELECT><input class="form gradationColorInputText" type="text" name="pst" size="8">
					<input class="gradationColorInputColorPicker" type="color" name="colorPickerPst" data-dn-palette-change="colorPickerChange" value="#ffffff"><br>
					<SELECT name="p_ed" data-dn-palette-change="GetPalette">
						<option>1</option>
						<option>2</option>
						<option>3</option>
						<option>4</option>
						<option>5</option>
						<option>6</option>
						<option>7</option>
						<option>8</option>
						<option>9</option>
						<option>10</option>
						<option>11</option>
						<option selected>12</option>
						<option>13</option>
						<option>14</option>
					</SELECT><input class="form gradationColorInputText" type="text" name="ped" size="8">
					<input class="gradationColorInputColorPicker" type="color" name="colorPickerPed" data-dn-palette-change="colorPickerChange" value="#ffffff">
					<div id="psft"></div>
				</FORM>
			</div>
			<script nonce="{{$csp_nonce}}">
				"use strict";
				if(DynamicColor) PaletteListSetColor();
		</script>
		</div>
	</div>
	<!--動的パレット制御関連 ここまで-->


	<div class="centering">
		<!--描画時間動的表示-->
		<div class="applet_painttime">
			<form name="watch">描画時間
				<input type="text" size="20" name="count" class="input_count_timer" readonly>
			</form>
		<script nonce="{{$csp_nonce}}">
		"use strict";
		document.addEventListener('DOMContentLoaded',()=>{
		let s,m,h,d;let timerID=10;const stime=Date.now();function SetTimeCount(){const now=Date.now();s=Math.floor((now-stime)/1E3);let disp="";86400<=s&&(d=Math.floor(s/86400),disp+=d+"\u65e5",s-=86400*d);3600<=s&&(h=Math.floor(s/3600),disp+=h+"\u6642\u9593",s-=3600*h);60<=s&&(m=Math.floor(s/60),disp+=m+"\u5206",s-=60*m);document.forms.namedItem("watch").count.value=disp+s+"\u79d2";clearTimeout(timerID);timerID = setTimeout(()=>{ SetTimeCount(); }, 250);};
		SetTimeCount();
		});
		</script>
		</div>
		<!--描画時間動的表示 ここまで-->
		<p>@if($anime) ★描画アニメ記録中★@endif</p>
		<!--お絵かき設定値の再設定関連-->
		<!--お絵かき設定値の再設定関連 ここまで-->
		<a href="{{$self}}?mode=piccom" target="_blank" rel="noopener">アップロード途中の画像</a>
	</div>
	<!--PaintBBS HELP START-->
	<div class="paintbbs_memo">
		<div>基本の動作(恐らくこれだけは覚えておいた方が良い機能)</div>
		<div>
			&lt;基本&gt;<br>PaintBBSでは右クリック,ctrl+クリック,alt+クリックは同じ動作をします。<br>基本的に操作は一回のクリックか右クリックで動作が完了します。(ベジエやコピー使用時を除く)<br><br>&lt;ツールバー&gt;<br>ツールバーの殆どのボタンは複数回クリックして機能を切り替える事が出来ます。<br>右クリックで逆周り。パレットの色,マスクの色,一時保存ツールに現在の状態を登録、レイヤー表示非表示切り替え等全て右クリックです。<br>逆にクリックでパレットの色と一時保存ツールに保存しておいた状態を取り出せます。<br><br>&lt;キャンバス部分&gt;<br>右クリックで色をスポイトします<br>ベジエやコピー等の処理の途中で右クリックを押すとリセットします。
		</div><br>
		<div>特殊動作(使う必要は無いが慣れれば便利な機能)</div>
		<div>
			&lt;ツールバー&gt;<br>値を変更するバーはドラッグ時バーの外に出した場合変化が緩やかになりますのでそれを利用して細かく変更する事が出来ます。<br>パレットはShift+クリックで色をデフォルトの状態に戻します。<br><br>&lt;キーボードのショートカット&gt;<br>Bで鉛筆,Eで消しゴム。<br>+で拡大-で縮小。<br>
			<br>Ctrl+ZかCtrl+Uで元に戻す、Ctrl+Alt+ZかCtrl+Yでやり直し。<br>Escでコピーやベジエのリセット。（右クリックでも同じ）
			<br>スペースキーを押しながらキャンバスをドラッグするとスクロールの自由移動。<br>左括弧 [ 、右括弧 ] 、Ctrl+Alt+ドラッグで線の幅を変更。<br><br>&lt;コピーツールの特殊な利用方法&gt;<br>レイヤー間の移動は現時点ではコピーとレイヤー結合のみです。コピーでの移動方法は、<br>まず移動したいレイヤー上の長方形を選択後、移動させたいレイヤーを選択後に通常のコピーの作業を<br>続けます。そうする事によりレイヤー間の移動が可能になります。<br>
		</div><br>
		<div>ツールバーのボタンと特殊な機能の簡単な説明</div>
		<div>
			<ul>
				<li>ペン先(通常ペン,水彩ペン,テキスト)<br>メインのフリーライン系のペンとテキスト<br><br></li>
				<li>ペン先2(トーン,ぼかし,他)<br>特殊な効果を出すフリーライン系のペン<br><br></li>
				<li>図形(円や長方形)<br>長方形や円等の図形<br><br></li>
				<li>特殊(コピーやレイヤー結合,反転等)<br>コピーは一度選択後、ドラッグして移動、コピーさせるツールです。<br><br></li>
				<li>マスクモード指定(通常,マスク,逆マスク）<br>マスクで登録されている色を描写不可にします。逆マスクはその逆。<br>通常でマスク無し。また右クリックでマスクカラーの変更が可能。<br><br></li>
				<li>
					消しゴム(消しペン,消し四角,全消し)<br>透過レイヤー上を白で塗り潰した場合、下のレイヤーが見えなくなりますので上位レイヤーの線を消す時にはこのツールで消す様にして下さい。全消しはすべてを透過ピクセル化させるツールです。<br>全消しを利用する場合はこのツールを選択後キャンバスをクリックでOK。<br>消しゴムは独立した線の幅を持っています。<br><br>
				</li>
				<li>描写方法の指定。(手書き,直線,ベジエ曲線)<br>ペン先,描写機能指定ではありません。<br>また適用されるのはフリーライン系のツールのみです。<br><br></li>
				<li>カラーパレット群<br>クリックで色取得。右クリックで色の登録。Shift+クリックでデフォルト値。<br><br></li>
				<li>RGBバーとalphaバー<br>細かい色の変更と透過度の変更。Rは赤,Gは緑,Bは青,Aは透過度を指します。<br>トーンはAlphaバーで値を変更する事で密度の変更が可能です。<br><br></li>
				<li>線幅変更ツール<br>水彩ペンを選択時に線幅を変更した時、デフォルトの値がalpha値に代入されます。<br><br></li>
				<li>線一時保存ツール<br>クリックでデータ取得。右クリックでデータの登録。(マスク値は登録しません)<br><br></li>
				<li>
					レイヤーツール<br>PaintBBSは透明なキャンバスを二枚重ねたような構造になっています。<br>つまり主線を上に書き、色を下に描くと言う事も可能になるツールです。<br>通常レイヤーと言う種類の物ですので鉛筆で描いたような線もキッチリ透過します。<br>クリックでレイヤー入れ替え。右クリックで選択されているレイヤーの表示、非表示切り替え。<br><br>
				</li>
			</ul>
		</div>投稿に関して： <div>
			絵が完成したら投稿ボタンで投稿します。<br>絵の投稿が成功した場合は指定されたURLへジャンプします。<br>失敗した場合は失敗したと報告するのみでどこにも飛びません。<br>単に重かっただけである場合、少し間を置いた後、再度投稿を試みて下さい。<br>この際二重で投稿される場合があるかもしれませんが<br>それはWebサーバーかCGI側の処理ですのであしからず。
		</div>
	</div>
	<!--PaintBBS HELP END-->
	@endif
	@endif
	{{-- お絵かきモード ここまで --}}
	{{-- 動画表示モード --}}
	{{--
	// pch_mode…動画表示モードのとき true が入る
	// paintbbs…PaintBBSのPCHファイルなら true が入る
	// normal…しぃペインターのSPCHファイルなら true が入る
	// w…アプレット領域サイズ(横)
	// h…アプレット領域サイズ(縦)
	// picw…キャンバスサイズ(横)
	// pich…キャンバスサイズ(縦)
	// pchfile…動画ファイル名(.pch or .spch)
	// speed…動画再生スピード初期値
	// datasize…動画ファイルサイズ(Byte)
	--}}
	@if($pch_mode)
	</header>
	
	<div class="appstage" style="width:{{$w}}px; max-width:100%; aspect-ratio:{{$w}} / {{$h}}; display:block;">
	@if($type_neo)
	<div class="neo-applet-pch" data-width="{{$w}}" data-height="{{$h}}"></div>
	<script nonce="{{$csp_nonce}}">
	"use strict";
	Neo.params ={
		pch:{
		image_width:{{$picw}},
		image_height:{{$pich}},
		pch_file:"{{$pchfile}}",
		speed:{{$speed}},
		neo_enable_zoom_out:true,
		neo_viewer_buttonswrapper_top:true,
		neo_viewer_max_width_100: true,
		}		
	}
	</script>	
	@endif
	@if(!$type_neo)
					@if($paintbbs)
		<applet name="pch" code="pch.PCHViewer.class"
			archive="PCHViewer.jar,PaintBBS.jar" width="{{$w}}" height="{{$h}}" MAYSCRIPT>
			@endif
					@if($normal)
			<applet name="pch" code="pch2.PCHViewer.class" archive="PCHViewer.jar,spainter_all.jar" codebase="./"
				width="{{$w}}" height="{{$h}}">
				<param name="res.zip" value="res.zip">
				{{-- しぃペインターv1.05_9以前を使うなら res_normal.zip に変更 --}}
				<param name="tt.zip" value="tt_def.zip">
				<param name="tt_size" value="31">
				@endif
				<param name="image_width" value="{{$picw}}">
				<param name="image_height" value="{{$pich}}">
				<param name="pch_file" value="{{$pchfile}}">
				<param name="speed" value="{{$speed}}">
				<param name="buffer_progress" value="false">
				<param name="buffer_canvas" value="false">
		</applet>
		@endif
	</div>
	<div class="pch_download">
		<A href="{{$pchfile}}" target="_blank" rel="nofollow noopener noreferrer">Download</A><br>
		<small>Datasize : {{$datasize}} KB</small><br>
		<a href="{{$self}}?res={{$oyano}}#{{$no}}">{{$title}}</a> / <a href="#" data-action="close">閉じる</a>
	</div>
	<script src="lib/{{$jquery}}"></script>
	<script src="{{$skindir}}js/basic_common.js?{{$ver}}"></script>
	@endif
	<!--動画表示モード ここまで-->
	{{--
	<!--コンティニューモード --> --}}
	{{--
	// continue_mode…コンティニューモードのとき true が入る
	// home…ホームページURL
	// self…POTI-boardのスクリプト名
	// self2…入口(TOP)ページのURL
	// picfile…画像URL
	// picw…画像サイズ(横)
	// pich…画像サイズ(縦)
	// painttime…描画時間
	// no…記事No
	// pch…動画ファイル名
	// ext…画像拡張子
	// ctype_pch…動画より続きが描けるとき true が入る
	// ctype_img…画像より続きが描けるとき true が入る
	// applet…しぃペインターが使用できるとき true が入る
	// usepbbs…しぃペインターとPaintBBSの両方が使用できるとき true が入る
	// palette…パレット選択用データ(selectタグ用option配列)
	--}}

	@if($continue_mode)

	<nav>
		<div id="self2">
			[<a href="{{$self}}?res={{$oyano}}#{{$no}}">{{$title}}</a>]
		</div>
	</nav>
	</header>
	<div class="centering">
		<!--クッキー読込み用JavaScript(必須)-->
		<Script src="loadcookie.js?{{$ver}}"></script>
		<!--画像と描画時間-->
		<div class="continue_img">
			<img src="{{$picfile}}" width="{{$picw}}" height="{{$pich}}"
				alt="@if($sub){{$sub}} @endif @if($name) by {{$name}} @endif{{$picw}} x {{$pich}}"
				title="@if($sub){{$sub}} @endif @if($name) by {{$name}} @endif{{$picw}} x {{$pich}}">
		</div>
		<div class="continue_painttime">@if($painttime) 描画時間：{{$painttime}}@endif</div>
		<!--コンティニューフォーム欄-->
		<div class="continue_post_form">
			@if($download_app_dat)
			<form action="{{$self}}" method="post">
				<input type="hidden" name="mode" value="download">
				<input type="hidden" name="no" value="{{$no}}">
				<span class="input_disp_none"><input type="text" value="" autocomplete="username"></span>
				<span class="nk">削除キー<input type="password" name="pwd" value="" class="paint_password"
						autocomplete="current-password"></span>
				<input type="submit" value="{{$pch_ext}}ファイルをダウンロード">
			</form>
			@endif

			<form action="{{$self}}" method="post">
				<input type="hidden" name="mode" value="contpaint">
				<input type="hidden" name="anime" value="true">
				<input type="hidden" name="picw" value="{{$picw}}">
				<input type="hidden" name="pich" value="{{$pich}}">
				<input type="hidden" name="no" value="{{$no}}">
				<input type="hidden" name="pch" value="{{$pch}}">
				<input type="hidden" name="ext" value="{{$ext}}">
				<span class="nk">
					<select name="ctype" class="paint_select">
						@if($ctype_pch) <option value="pch">動画より続きを描く</option>@endif
						@if($ctype_img) <option value="img">画像より続きを描く</option>@endif
					</select>
					画像は <select name="type" class="paint_select" id="select_post">
						<option value="rep">差し換え</option>
						<option value="new">新規投稿</option>
					</select>
				</span>
				<span class="nk" id="span_cont_paint_same_thread">
					<input type="checkbox" name="cont_paint_same_thread" id="cont_paint_same_thread" value="on"
						checked="checked"><label for="cont_paint_same_thread" class="bold_gray">同じスレッドに投稿する</label>
				</span>
				<br>
				{{--
				//select_app ツールの選択メニューを出す時にtrueが入る
				//use_shi_painter しぃペインターを使う設定の時にtrueが入る
				//use_chickenpaint を使う設定の時にtrueが入る
				//app_to_use 動画やレイヤー情報などの固有形式があるときに対応するアプリが入る
				--}}

				@if($select_app)
				<select name="shi" class="paint_select">
					@if($use_neo)<option value="neo">PaintBBS NEO</option>@endif
					@if($use_tegaki)<option value="tegaki">Tegaki</option>@endif
					@if($use_axnos)<option value="axnos">Axnos Paint</option>@endif
					@if($use_shi_painter) <option value="1" class="for_pc">しぃペインター</option>@endif
					@if($use_chickenpaint) <option value="chicken">litaChix</option>@endif
					@if($use_klecks)<option value="klecks">Klecks</option>@endif
				</select>
				@endif
{{-- 選択メニューを出さない時に起動するアプリ --}}
			@if($app_to_use)
				<input type="hidden" name="shi" value="{{$app_to_use}}">
				@endif

				@if($use_select_palettes)
				<span class="palette_type">PALETTE</span> <select name="selected_palette_no" title="パレット"
					class="paint_select palette_type">{!!$palette_select_tags!!}</select>
				@endif
				<span class="input_disp_none"><input type="text" value="" autocomplete="username"></span>
				<span class="nk" id="span_cont_pass">削除キー<input type="password" name="pwd" value="" class="paint_password"
						autocomplete="current-password"></span>
				<input type="submit" value="続きを描く">

			</form>
		</div>
		<!--コンティニュー説明-->
		<div class="howtocontinue">
			<ul id="up_desc">
				@if($newpost_nopassword)
				<li>新規投稿なら削除キーがなくても続きを描く事ができます。</li>
				@else
				<li>続きを描くには描いたときの削除キーが必要です。</li>
				@endif
			</ul>
		</div>

<script nonce="{{$csp_nonce}}">
	"use strict";
		// 新規投稿時にのみ、同じスレッドに投稿するボタンを表示
	document.getElementById('select_post').addEventListener('change', function() {
		const idx=document.getElementById('select_post').selectedIndex;
		// console.log(idx);
		const cont_paint_same_thread=document.getElementById('span_cont_paint_same_thread');
		const cont_pass=document.getElementById('span_cont_pass');
		if(idx === 1){
			if(cont_paint_same_thread){
				cont_paint_same_thread.style.display = "inline-block";
			}
			@if($newpost_nopassword) 
			if(cont_pass){
			cont_pass.style.display = "none";
			}
			@endif
		}else{
			if(cont_paint_same_thread){
				cont_paint_same_thread.style.display = "none";
			}
			@if($newpost_nopassword) 
			if(cont_pass){
				cont_pass.style.display = "inline-block";
			}
			@endif
		}
	});
		</script>

		<!--JavaScriptの実行(クッキーを読込み、フォームに値をセット)-->
		<script nonce="{{$csp_nonce}}">
			"use strict";
			document.addEventListener('DOMContentLoaded',()=>l(),false);
		</script>
	</div>
	<script src="lib/{{$jquery}}"></script>
	<script src="{{$skindir}}js/basic_common.js?{{$ver}}"></script>
	@endif
	<!--コンティニューモード ここまで-->
	<footer>
	{{--著作権表示 削除しないでください--}}
		@include('parts.copyright')
	</footer>
@if($paint_mode && !$chickenpaint)
<script nonce="{{$csp_nonce}}">
//Petit Note (c)さとぴあ @satopian 2021-2026 MIT License
//https://paintbbs.sakura.ne.jp/
"use strict";
class appletFit{
	constructor(){
		this.view = null;
		this.isFit=false;
		this.fitLabel = {
			on:  "フィット解除",  // フィット中の表示
			off: "フィット"  // 解除中の表示
		};
		this.neo_origAppW = {{$w}};
		this.neo_origAppH = {{$h}};
		this.resizeTicking = false;
		this.appFitBtn = document.getElementById("neo-appletfit");
		this.updateWidthHeight();
		this.hideButton();
		this.listener();
	}

	applyFit(){
		if(!this.view){
				return;
		} 
		if (this.isFit) {
			// ウィンドウに合わせる
			this.updateWidthHeight();
			this.view.style.width = `${this.newWidth}px`;
			this.view.style.height = `${this.newHeight}px`;
			@if($useneo)
			Neo.disableGridTouchMove = screen.width>=600 ? true : false;
			@endif
		} else {
			// 元のサイズに戻す(インラインstyleを初期値にもどす)
			this.view.style.width = `${this.neo_origAppW}px`;
			this.view.style.height = `${this.neo_origAppH}px`;
			@if($useneo)
			Neo.disableGridTouchMove = false;
			@endif
		}
	}
	handleClick(){
		this.view = @if($useneo) document.getElementById("neo-pageView"); @else document.paintbbs; @endif
		if(!this.view){
			return;
		}
		this.isFit = !this.isFit;
		this.appFitBtn.textContent = this.isFit ? this.fitLabel.on : this.fitLabel.off;
		this.applyFit();
		@if($useneo)
		Neo.resizeCanvas();
		@endif
	requestAnimationFrame(() => {
			this.applyFit();
			@if($useneo)
			Neo.resizeCanvas();
			@endif
		});
	}
	updateWidthHeight(){
		this.newWidth =  Math.max(document.documentElement.clientWidth - 195,400);
		this.newHeight = Math.max(document.documentElement.clientHeight - 112,400);
	}
	hideButton(){
		@if(!$useneo)
		this.updateWidthHeight();
		if(this.newWidth<this.neo_origAppW||this.newHeight<this.neo_origAppH){
			this.appFitBtn.style.display="none";
		}else{
			this.appFitBtn.style.display="";
		}
		@endif
	}
	listener(){
		if (!this.appFitBtn) {
			console.warn("#neo-appletfit not found. The fit button is disabled.");
			return;
		}
		this.appFitBtn.addEventListener("click", () => this.handleClick());

		// 画面サイズが変わったとき(フィット中だけ追従)
		window.addEventListener("resize", () => {
			this.hideButton();
			if (!this.isFit || this.resizeTicking) return;
			this.resizeTicking = true;
			requestAnimationFrame(() => {
				this.applyFit();
				@if($useneo)
				Neo.resizeCanvas({updateDestCanvas:false});
				@endif
				this.resizeTicking = false;
			});
		});
	}
}
if (document.getElementById("neo-appletfit")) {
	new appletFit();
}

@if($useneo)
document.addEventListener('DOMContentLoaded',()=>{

	const neo_toolSide = document.getElementById('neo-tool-side');
		if(neo_toolSide){
			neo_toolSide.addEventListener('change', (e) => {
				if(!e.target)return
				if(e.target instanceof HTMLInputElement){
					if(e.target.dataset?.value){
						Neo.setToolSide(e.target.dataset.value === 'true');
					}
				}
			});
		}
		/** 0-5の範囲で手ぶれ補正の初期値を設定する*/
		Neo.setStabilizeLevel(1);
		/** 手ぶれ補正のレベルを設定*/
		const neo_stabilizeLevel = document.getElementById('stabilize-level');
		if(neo_stabilizeLevel){
			neo_stabilizeLevel.addEventListener('input', (e) => {
				Neo.setStabilizeLevel(e.target.value);
			});
		}
});
@endif

/**
 *  動的パレット(Dynamic Palette)の操作を属性で受ける。値は対応表にあるものだけ実行する
 */
const dnPaletteClick = {
  PaletteSave, PaletteNew, PaletteRenew, PaletteDel,
  PaletteMatrixGet, PalleteMatrixSet, PalleteMatrixHelp, ChengeGrad,
  P_Effect: (el) => P_Effect(Number(el.dataset.dnPaletteArg)),
};
const dnPaletteChange = { setPalette, GetPalette, colorPickerChange };
const dnPaletteMouseover = { selectText: (el) => el.select() };

const dnPaletteListen = (form, type, attr, table) => {
  form.addEventListener(type, (e) => {
    const el = e.target instanceof Element ? e.target.closest(`[${attr}]`) : null;
    if (el instanceof HTMLElement) table[el.getAttribute(attr)]?.(el);
  });
};

for (const name of ["Palette", "grad"]) {
  const form = document.forms.namedItem(name);
  if (!form) continue;
  dnPaletteListen(form, "click", "data-dn-palette-click", dnPaletteClick);
  dnPaletteListen(form, "change", "data-dn-palette-change", dnPaletteChange);
  dnPaletteListen(form, "mouseover", "data-dn-palette-mouseover", dnPaletteMouseover);
}
</script>
@endif
</body>
</html>
