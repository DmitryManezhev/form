<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$this->setFrameMode(false);
use \Bitrix\Main\Localization\Loc;

$isOCB = $arResult['arForm']['ID'] == TSolution::getFormID(VENDOR_PARTNER_NAME.'_'.VENDOR_SOLUTION_NAME.'_quick_buy');
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdn.skypack.dev/@georgedoescode/spline@1.0.1"></script>

<div class="maxwidth-theme">
    <div id="consultation" class="consultation container">
        <!-- Органический анимированный фон -->
        <div class="organic-background">
            <!-- Основной слой -->
            <svg class="blob-svg" viewBox="0 0 200 200">
                <defs>
                    <linearGradient id="gradient1" gradientTransform="rotate(45)">
                        <stop offset="0%" stop-color="rgba(255, 156, 160, 0.7)" />
                        <stop offset="100%" stop-color="rgba(254, 207, 238, 0.9)" />
                    </linearGradient>
                </defs>
                <path id="blob1" d="" fill="url('#gradient1')"></path>
            </svg>

            <!-- Второй слой -->
            <svg class="blob-svg blob-layer-1" viewBox="0 0 200 200">
                <defs>
                    <linearGradient id="gradient2" gradientTransform="rotate(135)">
                        <stop offset="0%" stop-color="rgba(247, 114, 209, 0.5)" />
                        <stop offset="100%" stop-color="rgba(200, 114, 242, 0.7)" />
                    </linearGradient>
                </defs>
                <path id="blob2" d="" fill="url('#gradient2')"></path>
            </svg>

            <!-- Третий слой -->
            <svg class="blob-svg blob-layer-2" viewBox="0 0 200 200">
                <defs>
                    <linearGradient id="gradient3" gradientTransform="rotate(225)">
                        <stop offset="0%" stop-color="rgba(105, 117, 221, 0.6)" />
                        <stop offset="100%" stop-color="rgba(115, 85, 176, 0.8)" />
                    </linearGradient>
                </defs>
                <path id="blob3" d="" fill="url('#gradient3')"></path>
            </svg>
        </div>

        <div class="consultation__block">
            <div class="consultation__right">
                <?if($arResult["isFormTitle"]):?>
                    <h2 class="consultation__title"><?=$arResult["FORM_TITLE"]?></h2>
                <?else:?>
                    <h2 class="consultation__title"><?=Loc::getMessage("FORM_DEFAULT_TITLE")?></h2>
                <?endif;?>
                
                <?if($arResult["isFormDescription"] == "Y"):?>
                    <p class="consultation__text"><?=$arResult["FORM_DESCRIPTION"]?></p>
                <?endif;?>
            </div>

            <div class="consultation__form">
                <div class="flexbox">
                    <div class="form consultation__<?=($arResult['FORM_NOTE'] ? ' success' : '')?><?=($arResult['isFormErrors'] == 'Y' ? ' error' : '')?>">

                        <?if($arResult["isFormNote"] == "Y"):?>
                            <!-- Сообщение об успешной отправке -->
                            <div class="form-inner form-inner--popup">
                                <div class="form-send">
                                    <div class="flexbox flexbox--direction-column flexbox--align-center">
                                        <div class="form-send__icon">
                                            <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                                                <circle cx="40" cy="40" r="38" stroke="#18BB44" stroke-width="4"/>
                                                <path d="M25 40L35 50L55 30" stroke="#18BB44" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div class="form-send__info">
                                            <div class="form-send__info-title switcher-title font_24">
                                                <?=Loc::getMessage($isOCB ? "THANKS_ORDER_TEXT" : "THANKS_TEXT")?>
                                            </div>
                                            <div class="form-send__info-text">
                                                <?if($arResult["isFormErrors"] == "Y"):?>
                                                    <?=$arResult["FORM_ERRORS_TEXT"]?>
                                                <?else:?>
                                                    <?=$arResult["FORM_NOTE"]?>
                                                <?endif;?>
                                                <script>
                                                    if(typeof BX !== 'undefined' && arAsproOptions['THEME']['USE_FORMS_GOALS'] !== 'NONE') {
                                                        var id = '_'+'<?=((isset($arResult["arForm"]["ID"]) && $arResult["arForm"]["ID"]) ? $arResult["arForm"]["ID"] : $arResult["ID"])?>';
                                                        var eventdata = {goal: 'goal_webform_success' + (arAsproOptions['THEME']['USE_FORMS_GOALS'] === 'COMMON' ? '' : id)};
                                                        BX.onCustomEvent('onCounterGoals', [eventdata]);
                                                    }
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?else:?>
                            <!-- Форма -->
                            <?=$arResult["FORM_HEADER"]?>
                            <?=bitrix_sessid_post();?>
                            
                            <div class="consultation__grid">
                                <?if($arResult["isFormErrors"] == "Y"):?>
                                    <div class="form-error alert alert-danger"><?=$arResult["FORM_ERRORS_TEXT"]?></div>
                                <?endif;?>

                                <?if(is_array($arResult["QUESTIONS"])):?>
                                    <?foreach($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion):?>
                                        <div class="form-group" data-sid="<?=$FIELD_SID?>">
                                            <label class="consultation__label" for="form_<?=$FIELD_SID?>">
                                                <?=$arQuestion["CAPTION"]?>
                                                <?if($arQuestion["REQUIRED"] == "Y"):?>
                                                    <span class="required-star">*</span>
                                                <?endif;?>
                                            </label>
                                            
                                            <?
                                            // Определяем тип поля
                                            $inputHTML = $arQuestion["HTML_CODE"];
                                            
                                            // Добавляем классы и атрибуты к полям
                                            $inputHTML = str_replace(
                                                'class="inputtext"',
                                                'class="form-control inputtext" id="form_'.$FIELD_SID.'"',
                                                $inputHTML
                                            );
                                            
                                            // Для textarea
                                            $inputHTML = str_replace(
                                                '<textarea',
                                                '<textarea class="form-control" id="form_'.$FIELD_SID.'"',
                                                $inputHTML
                                            );
                                            
                                            // Для select
                                            $inputHTML = str_replace(
                                                '<select',
                                                '<select class="form-control" id="form_'.$FIELD_SID.'"',
                                                $inputHTML
                                            );
                                            
                                            echo $inputHTML;
                                            ?>
                                            
                                            <?if(isset($arResult['FORM_ERRORS'][$FIELD_SID])):?>
                                                <div class="error-message"><?=htmlspecialcharsbx($arResult["FORM_ERRORS"][$FIELD_SID])?></div>
                                            <?endif;?>
                                        </div>
                                    <?endforeach;?>
                                <?endif;?>

                                <?if($arResult["isUseCaptcha"] == "Y"):?>
                                    <div class="captcha-row clearfix fill-animate">
                                        <label>
                                            <span><?=GetMessage("FORM_CAPTCHA_TITLE")?>&nbsp;<span class="required-star">*</span></span>
                                        </label>
                                        <div class="capcha__line">
                                            <div class="captcha_image">
                                                <img src="/bitrix/tools/captcha.php?captcha_sid=<?=htmlspecialcharsbx($arResult["CAPTCHACode"])?>" class="captcha_img" alt="CAPTCHA" />
                                                <input type="hidden" name="captcha_sid" class="captcha_sid" value="<?=htmlspecialcharsbx($arResult["CAPTCHACode"])?>" />
                                                <div class="captcha_reload"></div>
                                                <span class="refresh"><a href="javascript:;" rel="nofollow"><?=GetMessage("REFRESH")?></a></span>
                                            </div>
                                            <div class="captcha_input">
                                                <input type="text" class="form-control captcha" name="captcha_word" value="" required />
                                            </div>
                                        </div>
                                    </div>
                                <?else:?>
                                    <textarea name="nspm" style="display:none;"></textarea>
                                <?endif;?>
                            </div>

                            <div class="form-footer">
                                <div class="licence_block">
                                    <input type="hidden" name="aspro_lite_form_validate">
                                    <!-- Скрытый реальный чекбокс -->
                                    <input type="checkbox" id="licenses_popup_<?=$arResult["arForm"]["ID"];?>" name="licenses_popup" required value="Y" style="display: none;">
                                    
                                    <!-- Визуальный чекбокс (только для показа) -->
                                    <div class="form-checkbox-wrapper">
                                        <div class="form-checkbox-visual">
                                            <span class="checkbox-icon"></span>
                                            <span class="form-checkbox-text">Я ознакомлен(а) и согласен(на) с <a href="#" class="license-link" data-form-id="<?=$arResult["arForm"]["ID"];?>">политикой конфиденциальности</a> <span class="required-star">*</span></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-footer__submit">
                                    <input type="submit" class="btn btn-form btn-wide" value="<?=htmlspecialcharsbx(trim($arResult["arForm"]["BUTTON"]) == '' ? GetMessage("FORM_SUBMIT") : $arResult["arForm"]["BUTTON"])?>" name="web_form_submit" disabled>
                                </div>
                            </div>
                            
                            <?=$arResult["FORM_FOOTER"]?>
                        <?endif;?>

                        <script type="text/javascript">
                            BX.message({
                                FORM_FILE_DEFAULT: '<?=Loc::getMessage('FORM_FILE_DEFAULT')?>',
                                JS_REQUIRED: '<?=Loc::getMessage('JS_REQUIRED')?>',
                                JS_REQUIRED_LICENSES: '<?=Loc::getMessage('JS_REQUIRED_LICENSES')?>',
                                JS_FILE_BUTTON_NAME: '<?=Loc::getMessage('JS_FILE_BUTTON_NAME')?>'
                            });
                            
                            $(document).ready(function(){
                                // Управление модальным окном лицензии
                                var formId = '<?=$arResult["arForm"]["ID"];?>';
                                var $form = $('form[name="<?=$arResult["arForm"]["VARNAME"]?>"]');
                                var $submitBtn = $form.find('input[type="submit"]');
                                var $licenseCheckbox = $('#licenses_popup_' + formId); // Скрытый реальный чекбокс
                                var $visualCheckbox = $('.checkbox-icon'); // Визуальный чекбокс
                                var $modal = $('#licenseModal');
                                var $modalBody = $modal.find('.license-modal__body');
                                var $acceptBtn = $('#acceptLicense');
                                var $declineBtn = $('#declineLicense');
                                var $closeBtn = $modal.find('.license-modal__close');
                                var scrolledToBottom = false;

                                console.log('Форма инициализирована:', {
                                    formId: formId,
                                    modal: $modal.length,
                                    checkbox: $licenseCheckbox.length,
                                    visualCheckbox: $visualCheckbox.length,
                                    acceptBtn: $acceptBtn.length,
                                    declineBtn: $declineBtn.length
                                });

                                // Изначально кнопка отправки заблокирована
                                $submitBtn.prop('disabled', true);

                                // Открытие модального окна при клике на всю область чекбокса или ссылку
                                $(document).on('click', '.license-link, .form-checkbox-visual', function(e){
                                    e.preventDefault();
                                    e.stopPropagation();
                                    console.log('Открытие модального окна');
                                    $modal.css('display', 'flex');
                                    $('body').css('overflow', 'hidden');
                                    scrolledToBottom = false;
                                    $acceptBtn.prop('disabled', true);
                                    
                                    // Сбрасываем прокрутку в начало
                                    $modalBody.scrollTop(0);
                                });

                                // Закрытие модального окна
                                function closeModal() {
                                    $modal.fadeOut(300);
                                    $('body').css('overflow', '');
                                }

                                $closeBtn.on('click', closeModal);
                                $modal.find('.license-modal__overlay').on('click', closeModal);
                                $declineBtn.on('click', function(){
                                    $licenseCheckbox.prop('checked', false);
                                    $submitBtn.prop('disabled', true);
                                    closeModal();
                                });

                                // Отслеживание прокрутки до конца
                                $modalBody.on('scroll', function(){
                                    var scrollTop = $(this).scrollTop();
                                    var scrollHeight = $(this)[0].scrollHeight;
                                    var clientHeight = $(this)[0].clientHeight;
                                    
                                    // Проверяем, прокрутили ли до конца (с небольшим запасом в 50px)
                                    if(scrollTop + clientHeight >= scrollHeight - 50) {
                                        scrolledToBottom = true;
                                        $acceptBtn.prop('disabled', false);
                                    }
                                });

                                // Принятие лицензии
                                $acceptBtn.on('click', function(){
                                    console.log('Клик по кнопке Принять, scrolledToBottom:', scrolledToBottom);
                                    if(scrolledToBottom) {
                                        // Устанавливаем реальный чекбокс
                                        $licenseCheckbox.prop('checked', true);
                                        // Показываем визуальную галочку
                                        $visualCheckbox.addClass('checked');
                                        console.log('Чекбокс установлен, checked:', $licenseCheckbox.is(':checked'));
                                        closeModal();
                                        checkFormValidity();
                                    } else {
                                        alert('Пожалуйста, прокрутите документ до конца');
                                    }
                                });

                                // Блокируем прямой клик по визуальному чекбоксу
                                $(document).on('click', '.checkbox-icon', function(e){
                                    e.preventDefault();
                                    e.stopPropagation();
                                    // Открываем модалку для ознакомления
                                    $('.license-link').trigger('click');
                                });
                                        checkFormValidity();
                                    }
                                });

                                // Снятие галочки при клике на чекбокс (открываем модалку заново)
                                $licenseCheckbox.on('change', function(){
                                    if(!$(this).is(':checked')) {
                                        $submitBtn.prop('disabled', true);
                                    } else {
                                        // Если пытаются поставить галочку напрямую, открываем модалку
                                        $(this).prop('checked', false);
                                        $('.license-link').trigger('click');
                                    }
                                });

                                // Проверка валидности всей формы
                                function checkFormValidity() {
                                    var isValid = true;
                                    
                                    // Проверяем все обязательные поля
                                    $form.find('input[required], textarea[required], select[required]').each(function(){
                                        if(!$(this).val() || $(this).val().trim() === '') {
                                            isValid = false;
                                            return false;
                                        }
                                    });
                                    
                                    // Проверяем чекбокс лицензии
                                    if(!$licenseCheckbox.is(':checked')) {
                                        isValid = false;
                                    }
                                    
                                    $submitBtn.prop('disabled', !isValid);
                                }

                                // Отслеживание изменений в полях формы
                                $form.find('input, textarea, select').on('input change', function(){
                                    checkFormValidity();
                                });

                                // Первоначальная проверка
                                checkFormValidity();

                                // Валидация формы
                                $('form[name="<?=$arResult["arForm"]["VARNAME"]?>"]').validate({
                                    highlight: function(element){
                                        $(element).closest('.form-group').addClass('error');
                                    },
                                    unhighlight: function(element){
                                        $(element).closest('.form-group').removeClass('error');
                                    },
                                    submitHandler: function(form){
                                        if($('form[name="<?=$arResult["arForm"]["VARNAME"]?>"]').valid()){
                                            setTimeout(function() {
                                                $(form).find('button[type="submit"], input[type="submit"]').attr("disabled", "disabled");
                                            }, 300);
                                            
                                            if(typeof BX !== 'undefined') {
                                                var eventdata = {
                                                    type: 'form_submit', 
                                                    form: form, 
                                                    form_name: '<?=$arResult["arForm"]["VARNAME"]?>'
                                                };
                                                BX.onCustomEvent('onSubmitForm', [eventdata]);
                                            }
                                            
                                            form.submit();
                                        }
                                    },
                                    errorPlacement: function(error, element){
                                        let uploader = element.closest('.uploader');
                                        if(uploader.length){
                                            error.insertAfter(uploader);
                                        } else {
                                            error.insertAfter(element);
                                        }
                                    },
                                    messages: {
                                        licenses_popup: {
                                            required: BX.message('JS_REQUIRED_LICENSES')
                                        }
                                    }
                                });

                                // Маска для телефона
                                if(typeof arAsproOptions !== 'undefined' && arAsproOptions['THEME']['PHONE_MASK'] && arAsproOptions['THEME']['PHONE_MASK'].length){
                                    var base_mask = arAsproOptions['THEME']['PHONE_MASK'].replace(/(\d)/g, '_');
                                    $('form[name="<?=$arResult["arForm"]["VARNAME"]?>"] input.phone, form[name="<?=$arResult["arForm"]["VARNAME"]?>"] input[type="tel"]').inputmask('mask', {
                                        'mask': arAsproOptions['THEME']['PHONE_MASK'], 
                                        'showMaskOnHover': false
                                    });
                                    
                                    $('form[name="<?=$arResult["arForm"]["VARNAME"]?>"] input.phone, form[name="<?=$arResult["arForm"]["VARNAME"]?>"] input[type="tel"]').blur(function(){
                                        if($(this).val() == base_mask || $(this).val() == ''){
                                            if($(this).hasClass('required')){
                                                $(this).parent().find('div.error').html(BX.message('JS_REQUIRED'));
                                            }
                                        }
                                    });
                                }

                                // Маска для даты
                                if(typeof arAsproOptions !== 'undefined' && arAsproOptions['THEME']['DATE_MASK'] && arAsproOptions['THEME']['DATE_MASK'].length){
                                    $('form[name="<?=$arResult["arForm"]["VARNAME"]?>"] input.date').inputmask('datetime', {
                                        'inputFormat': arAsproOptions['THEME']['DATE_MASK'],
                                        'placeholder': arAsproOptions['THEME']['DATE_PLACEHOLDER'],
                                        'showMaskOnHover': false
                                    });
                                }

                                // Обновление капчи
                                $('.captcha_reload, .refresh a').on('click', function(e){
                                    e.preventDefault();
                                    var captchaImg = $(this).closest('.captcha_image').find('img');
                                    var captchaSid = $(this).closest('.captcha_image').find('input[name="captcha_sid"]');
                                    
                                    $.get('/bitrix/tools/captcha.php?captcha_code=' + Math.random(), function(code){
                                        captchaImg.attr('src', '/bitrix/tools/captcha.php?captcha_sid=' + code);
                                        captchaSid.val(code);
                                    });
                                });

                                // Загрузка файлов
                                if(typeof $.fn.uniform !== 'undefined'){
                                    $('form[name="<?=$arResult["arForm"]["VARNAME"]?>"] input[type=file]').uniform({
                                        fileButtonHtml: BX.message('JS_FILE_BUTTON_NAME'), 
                                        fileDefaultHtml: BX.message('FORM_FILE_DEFAULT')
                                    });
                                }
                                
                                $(document).on('change', 'form[name="<?=$arResult["arForm"]["VARNAME"]?>"] input[type=file]', function(){
                                    if($(this).val()){
                                        $(this).closest('.uploader').addClass('files_add');
                                        $(this).valid();
                                    } else {
                                        $(this).closest('.uploader').removeClass('files_add');
                                    }
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно с политикой конфиденциальности -->
<div id="licenseModal" class="license-modal" style="display: none;">
    <div class="license-modal__overlay"></div>
    <div class="license-modal__content">
        <div class="license-modal__header">
            <h3 class="license-modal__title">Политика конфиденциальности</h3>
            <button class="license-modal__close" type="button">&times;</button>
        </div>
        <div class="license-modal__body">
            <div class="license-modal__text">
                <?$APPLICATION->IncludeFile(
                    SITE_DIR."include/licenses_detail.php",
                    array(),
                    array("MODE" => "html", "NAME" => "Политика конфиденциальности")
                );?>
            </div>
        </div>
        <div class="license-modal__footer">
            <button class="btn btn-accept" type="button" id="acceptLicense" disabled>Принять</button>
            <button class="btn btn-decline" type="button" id="declineLicense">Отклонить</button>
        </div>
    </div>
</div>

<script type="module">
    import { spline } from "https://cdn.skypack.dev/@georgedoescode/spline@1.0.1";
    import SimplexNoise from "https://cdn.skypack.dev/simplex-noise@2.4.0";

    class OrganicBlob {
        constructor() {
            this.simplex = new SimplexNoise();
            this.animationId = null;
            this.blobs = [];
            this.isInitialized = false;
            this.init();
        }

        init() {
            if(document.readyState === 'loading'){
                document.addEventListener('DOMContentLoaded', () => this.setupBlobs());
            } else {
                this.setupBlobs();
            }
        }

        setupBlobs() {
            const blobConfigs = [
                {
                    path: document.querySelector("#blob1"),
                    numPoints: 6,
                    radius: 65,
                    center: { x: 100, y: 100 },
                    noiseStep: 0.003,
                    amplitude: 18
                },
                {
                    path: document.querySelector("#blob2"),
                    numPoints: 8,
                    radius: 50,
                    center: { x: 100, y: 100 },
                    noiseStep: 0.004,
                    amplitude: 15
                },
                {
                    path: document.querySelector("#blob3"),
                    numPoints: 5,
                    radius: 75,
                    center: { x: 100, y: 100 },
                    noiseStep: 0.002,
                    amplitude: 20
                }
            ];

            this.blobs = blobConfigs.filter(config => config.path).map(config => ({
                ...config,
                points: this.createPoints(config),
                originalNoiseStep: config.noiseStep
            }));

            if(this.blobs.length > 0){
                this.animate();
                this.isInitialized = true;
            }
        }

        createPoints(config) {
            const points = [];
            const angleStep = (Math.PI * 2) / config.numPoints;

            for(let i = 0; i < config.numPoints; i++){
                const theta = i * angleStep;
                const x = config.center.x + Math.cos(theta) * config.radius;
                const y = config.center.y + Math.sin(theta) * config.radius;

                points.push({
                    x: x,
                    y: y,
                    originX: x,
                    originY: y,
                    noiseOffsetX: Math.random() * 1000,
                    noiseOffsetY: Math.random() * 1000
                });
            }

            return points;
        }

        noise(x, y) {
            return this.simplex.noise2D(x, y);
        }

        map(n, start1, end1, start2, end2) {
            return ((n - start1) / (end1 - start1)) * (end2 - start2) + start2;
        }

        animate() {
            this.blobs.forEach(blob => {
                if(!blob.path) return;

                blob.points.forEach(point => {
                    const nX = this.noise(point.noiseOffsetX, point.noiseOffsetX);
                    const nY = this.noise(point.noiseOffsetY, point.noiseOffsetY);
                    
                    const x = this.map(nX, -1, 1, point.originX - blob.amplitude, point.originX + blob.amplitude);
                    const y = this.map(nY, -1, 1, point.originY - blob.amplitude, point.originY + blob.amplitude);

                    point.x = x;
                    point.y = y;

                    point.noiseOffsetX += blob.noiseStep;
                    point.noiseOffsetY += blob.noiseStep;
                });

                try {
                    const pathData = spline(blob.points, 1, true);
                    blob.path.setAttribute("d", pathData);
                } catch(e) {
                    console.warn('Spline generation error:', e);
                }
            });

            this.animationId = requestAnimationFrame(() => this.animate());
        }

        start() {
            if(this.animationId){
                cancelAnimationFrame(this.animationId);
            }
            if(this.isInitialized){
                this.animate();
            }
        }

        stop() {
            if(this.animationId){
                cancelAnimationFrame(this.animationId);
                this.animationId = null;
            }
        }
    }

    let organicBlob;
    
    try {
        organicBlob = new OrganicBlob();
        
        window.organicBlobAnimation = {
            start: () => organicBlob?.start(),
            stop: () => organicBlob?.stop(),
            instance: organicBlob
        };
        
    } catch(error) {
        console.error('Failed to initialize organic blob animation:', error);
        
        const blobs = document.querySelectorAll('#blob1, #blob2, #blob3');
        blobs.forEach((blob, index) => {
            if(blob){
                const circle = `M 50,100 A 50,50 0 1,1 150,100 A 50,50 0 1,1 50,100 Z`;
                blob.setAttribute('d', circle);
            }
        });
    }
</script>
