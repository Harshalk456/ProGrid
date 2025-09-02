<?php if($displayPrompt === true) :?>
    <p>Click this button and just <b>paste (Ctrl + V)</b> the table in an Excel file</p>
<?php endif; ?>

<button class="<?php echo $buttonClass; ?>">Copy to Excel</button>

<script>
    var buttonClass = <?php echo '\'' . $buttonClass . '\''; ?>;
</script>
