<?php $this->breadcrumbs = ['Features Manual'];?>

<div class="help-content">
    <h1>Features Manual</h1>

    <h3>Adding a new machine</h3>
    <p>Creating a new machine can be done by clicking on the <?php echo CHtml::link('Machines', ['/machines']); ?> link in the main menu. In the new page that opens, you then have to click the <?php echo CHtml::link('Create Machines', ['/machines/create']); ?> link in the right side menu. You will be redirected to the “Machines” page where you can add new machine entries.</p>
    <p>If you want to update a machine, you can do so by clicking on the machine name in the <?php echo CHtml::link('List Machines', ['/machines']); ?> page, and then clicking on the “Update Machine" option in the side menu on the right.</p>
    <p>You can also update a machine from the <?php echo CHtml::link('Manage Machines', ['/machines/admin']); ?> link, and then clicking on the pencil icon corresponding to the machine you want to edit.</p>
    <p>Please be aware that in the “Create Machines” page all fields are required. Also, the Machine name field should be the “Brand name” and the “Batch size range” should be entered as a number range, such as xx-yy. Please note that the total sum of the “Usage” fields (Usage Projects, Usage After Sale, Usage Prototype, Usage Repair) should be 100.</p>
    <p>The machines you should add, are those for which the value is greater than 50.000 EURO, excluding logistic equipment and fixed equipment.</p>

<h3>Adding a new product</h3>
    <p>Creating a new product can be done by clicking on the <?php echo CHtml::link('Products', ['/products']); ?> link in the main menu. In the new page that opens, you then have to click the <?php echo CHtml::link('Create Products', ['/products/create']); ?> link in the right side menu.</p>
    <p>Please note that when you enter a new Product, the sum of all the quantity fields for all the “Booked hours per destination” entries, should be equal to the “Yearly Booked Hours” field.</p>
    <p>The sum of all the “Yearly booked hours per production technology for product” fields, should also be equal to the “Yearly Booked Hours” field.
    <p>The same correlation is in place for quantity fields, i.e. the sum of all the “Quantity” fields in the “Booked hours per destination” section, should be equal to the “Annual Quantity” field in the “Product” section.</p>
    <p>If you want to update a product, you can do so by clicking on the product name in the <?php echo CHtml::link('List Products', ['/products']); ?> page, and then clicking on the “Update Product” option in the side menu on the right.</p>
    <p>You can also update a product from the <?php echo CHtml::link('Manage Products', ['/products/admin']); ?> link, and then clicking on the pencil icon corresponding to the product you want to edit.</p>

    <h3>Inviting a temporary user</h3>
    <p>It is now possible to offer certain users anonymous accounts, with which they can add data in the application. This can be done based on a temporary link which the application generates, based on the parameters that you enter.</p>
    <p>If you need to use the “Invite User” functionality, you can do so by going to “My Account” and then clicking on <?php echo CHtml::link('Invite User', ['/temporaryUsers/create']); ?>.</p>
    <p>The link can be accessed 5 times for 5 days before it expires.</p>
    <p>Please keep in mind that invited users will have access only to the page you gave them access to, based on a link which expires in 5 days after it was created.</p>
    <p>If the access link used is not expired, and the Browser window used to access the form remains open (even overnight), the user will continue to have access to the form assigned to them. </P>
    <p>When the anonymous user enters data, after all the required fields have been filled in and the "Create & New" button is clicked, they will be redirected to the same create form they were given access to.</p>
</div>
