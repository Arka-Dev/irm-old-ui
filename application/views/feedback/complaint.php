<!-- Header -->
<header class="ex-header bg-gray">
    <div class="container text-center px-4 sm:px-8 xl:px-4">
        <h1>Raise A Complaint!</h1>
    </div> <!-- end of container -->
</header> <!-- end of ex-header -->
<!-- end of header -->

<div class="ex-basic-1 py-12 bg-complaint">
    <div class="container px-4 sm:px-8">
        <?php echo form_open('feedback/complaint', array("method" => "POST", "class"=>"w-full max-w-2xl", "id" => "complaint_form")); ?>
        <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-first-name">
                    First Name
                </label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="grid-first-name" type="text" name="first_name" placeholder="Jane">
            </div>
            <div class="w-full md:w-1/2 px-3">
                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-last-name">
                    Last Name
                </label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="grid-last-name" type="text" placeholder="Doe" name="last_name">
            </div>
        </div>
        <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full px-3">
            <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-password">
                Mobile Number
            </label>
            <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="grid-password" type="number" name="phone" placeholder="9999999999">
            <p class="text-gray-600 text-xs italic">Make it as long and as crazy as you'd like</p>
            </div>
        </div>
        <div class="flex flex-wrap -mx-3 mb-12">
            <div class="w-full px-3">
            <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="grid-password" name="passport">
                Complaint Note
            </label>
            <textarea class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="grid-password" type="text" name="note" placeholder=""></textarea>
            </div>
        </div>
        <div class="flex flex-wrap -mx-3 mb-12">
            <div class="w-full px-3">
                <div class="h-captcha" data-sitekey="<?php echo $site_key; ?>"></div>
            </div>
        </div>
        <div class="flex flex-wrap mb-6">
            <button class="btn-solid-lg" type="button" id="complaint_form_submit"><i class="fa fab fa-comments"></i>Raise Now</button>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>