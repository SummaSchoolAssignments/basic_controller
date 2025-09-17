<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>

<body>
    <a href="/">terug</a>
    <h1 class="text-3xl font-bold text-center py-8">Our Team</h1>

    <div class="flex flex-col gap-5 p-5 lg:flex-row lg:flex-wrap">
        <div class="p-4 border border-gray-300 rounded-lg bg-gray-50 lg:flex-1 lg:min-w-[300px] lg:max-w-[calc(50%-10px)]">
            <h3 class="mt-0 text-lg font-semibold text-gray-800">John Smith</h3>
            <p class="font-bold">CEO & Founder</p>
            <p>John has over 15 years of experience in business management and leads our company with vision and dedication.</p>
        </div>

        <div class="p-4 border border-gray-300 rounded-lg bg-gray-50 lg:flex-1 lg:min-w-[300px] lg:max-w-[calc(50%-10px)]">
            <h3 class="mt-0 text-lg font-semibold text-gray-800">Sarah Johnson</h3>
            <p class="font-bold">Head of Marketing</p>
            <p>Sarah brings creative marketing strategies and has helped grow our brand recognition significantly.</p>
        </div>

        <div class="p-4 border border-gray-300 rounded-lg bg-gray-50 lg:flex-1 lg:min-w-[300px] lg:max-w-[calc(50%-10px)]">
            <h3 class="mt-0 text-lg font-semibold text-gray-800">Mike Chen</h3>
            <p class="font-bold">Lead Developer</p>
            <p>Mike is our technical expert with expertise in web development and software architecture.</p>
        </div>

        <div class="p-4 border border-gray-300 rounded-lg bg-gray-50 lg:flex-1 lg:min-w-[300px] lg:max-w-[calc(50%-10px)]">
            <h3 class="mt-0 text-lg font-semibold text-gray-800">Lisa van der Berg</h3>
            <p class="font-bold">Project Manager</p>
            <p>Lisa ensures all projects run smoothly and delivers excellent results for our clients.</p>
        </div>

        <div class="p-4 border border-gray-300 rounded-lg bg-gray-50 lg:flex-1 lg:min-w-[300px] lg:max-w-[calc(50%-10px)]">
            <h3 class="mt-0 text-lg font-semibold text-gray-800">Thomas Mueller</h3>
            <p class="font-bold">Sales Director</p>
            <p>Thomas builds strong relationships with clients and drives our sales growth.</p>
        </div>
    </div>
</body>

</html>