<footer class="page-footer">
    <div class="row">
        <div class="col-md-6 footer-copyright" style="text-align: start;">
            <p class="mb-0"><span>&copy;<?php echo date('Y'); ?></span><span class="hide-on-small-only"> | <?php echo commonAttribute['titleName']; ?></span></p>
        </div>
        <div class="col-md-6 shopLoacation" style="text-align: end;">
            <p class="pull-right mb-0">
                <?php if (!empty($userData)) {
                    $urlToLand = '';
                    $uri = service('uri');
                    $url = $uri->getSegment(1);
                    if (!empty($url)) {
                        $urlToLand = '?redirect=' . $url;
                    }
                    echo $userData->userFirstName;
                    echo '  |  ';
                    if ($userData->defaultShopId >= 1) {
                        echo '<u><a href="defaultShopToWork' . $urlToLand . '">' . $userData->compName . '</a></u> ';
                    } else {
                        echo '<u><a href="defaultShopToWork' . $urlToLand . '">Set Location</a></u> ';
                    }
                } ?></p>
        </div>
    </div>
</footer>