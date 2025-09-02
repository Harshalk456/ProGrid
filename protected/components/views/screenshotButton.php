<?php if ($displayPrompt === true) :?>
    <?php if ($capturePage === true) :?>
        <p><small>Click this button to take a screenshot of the Page.</small></p>
    <?php else :?>
        <p><small>Click this button to take a screenshot of the Chart.</small>
        <small>This button will only copy the first chart on the page</small>.</p>
    <?php endif; ?>
<?php endif; ?>

<button id="<?php echo $buttonId; ?>"><?php echo $buttonLabel; ?></button>

<script>
    var buttonId = <?php echo '\'' . $buttonId . '\''; ?>;
    var capturePage = <?php echo $capturePage ? 'true' : 'false'; ?>;
    var captureAttr = <?php echo '"' . $captureAttribute . '"'; ?>;
</script>
