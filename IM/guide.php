<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Guidelines for Hypertension and Diabetes</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Clean font */
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: auto;
            overflow: hidden;
            background: white;
            padding: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        header {
            text-align: center;
            margin-bottom: 15px;
            padding: 15px;
            background: #007bff;
            color: white;
            border-radius: 8px 8px 0 0;
        }

        h1 {
            font-size: 2em;
            margin: 0;
        }

        h2 {
            color: #333;
            margin-top: 15px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        h3 {
            color: #007bff;
            margin-top: 10px;
        }

        ul {
            list-style-type: disc;
            margin-left: 20px;
            padding-left: 10px;
        }

        footer {
            text-align: center;
            padding: 10px 0;
            background: #333;
            color: #fff;
            border-radius: 0 0 8px 8px;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .resource-list {
            padding: 0;
        }

        .resource-list li {
            margin: 5px 0;
        }
        #backButton {
            display: inline-block; /* Allows padding and margin */
            background-color: #007bff; /* Blue background */
            color: white; /* White text */
            padding: 10px 15px; /* Padding around the text */
            font-size: 12px; /* Font size */
            border-radius: 5px; /* Rounded corners */
            text-decoration: none; /* Remove underline */
            transition: background-color 0.3s, transform 0.2s; /* Transition effects */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow effect */
            margin: 10px; /* Margin for spacing */
            width: 13%;
        }

        #backButton:hover {
            background-color: #0056b3; /* Darker blue on hover */
            transform: translateY(-2px); /* Slight lift effect */
        }

        #backButton:active {
            transform: translateY(0); /* Reset lift effect on click */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Reduce shadow on click */
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            h1 {
                font-size: 1.8em;
            }
            h2 {
                font-size: 1.4em;
            }
            h3 {
                font-size: 1.2em;
            }
            .container {
                padding: 10px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.5em;
            }
            h2 {
                font-size: 1.2em;
            }
            h3 {
                font-size: 1em;
            }
            ul {
                margin-left: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
    <a id="backButton" href="faculty_dashboard.php">Back</a>
        <header>
            <h1>Health Guidelines for Hypertension and Diabetes</h1>
        </header>

        <section class="hypertension">
            <h2>Guidelines for Hypertension</h2>
            <p>Hypertension, or high blood pressure, affects about <strong>1 in 3 adults</strong> in the United States. If left untreated, it can lead to serious health issues such as heart disease and stroke.</p>
            <h3>Symptoms of Hypertension</h3>
            <p>Hypertension often has no noticeable symptoms. However, some people may experience:</p>
            <ul>
                <li>Headaches</li>
                <li>Shortness of breath</li>
                <li>Nosebleeds</li>
                <li>Flushing</li>
                <li>Visual changes</li>
            </ul>
            <h3>Management Guidelines</h3>
            <p>Here are some guidelines to manage hypertension:</p>
            <ul>
                <li>Monitor your blood pressure regularly.</li>
                <li>Maintain a healthy weight through diet and exercise.</li>
                <li>Follow a balanced diet rich in fruits, vegetables, whole grains, and low-fat dairy products (DASH diet).</li>
                <li>Limit your salt intake to less than <strong>2,300 mg per day</strong>.</li>
                <li>Engage in regular physical activity (at least <strong>150 minutes</strong> of moderate exercise weekly).</li>
                <li>Avoid excessive alcohol consumption.</li>
                <li>Manage stress through relaxation techniques, such as yoga or meditation.</li>
                <li>Follow your doctor's advice regarding medications.</li>
            </ul>
            <h3>Prevention Tips</h3>
            <ul>
                <li>Eat a heart-healthy diet.</li>
                <li>Stay physically active.</li>
                <li>Maintain a healthy weight.</li>
                <li>Limit alcohol consumption.</li>
                <li>Avoid tobacco products.</li>
            </ul>
        </section>

        <section class="diabetes">
            <h2>Guidelines for Diabetes</h2>
            <p>Diabetes is a chronic condition affecting over <strong>463 million people worldwide</strong>. It occurs when the body cannot properly regulate blood sugar levels.</p>
            <h3>Symptoms of Diabetes</h3>
            <p>Common symptoms of diabetes include:</p>
            <ul>
                <li>Increased thirst and frequent urination</li>
                <li>Extreme fatigue</li>
                <li>Blurred vision</li>
                <li>Slow-healing sores</li>
                <li>Unexplained weight loss</li>
            </ul>
            <h3>Management Guidelines</h3>
            <p>Here are some guidelines to manage diabetes:</p>
            <ul>
                <li>Monitor your blood sugar levels regularly.</li>
                <li>Follow a balanced meal plan with appropriate portion sizes.</li>
                <li>Incorporate more whole grains, fruits, and vegetables into your diet.</li>
                <li>Limit sugary foods and drinks.</li>
                <li>Engage in regular physical activity (at least <strong>150 minutes</strong> of moderate exercise weekly).</li>
                <li>Take medications as prescribed by your healthcare provider.</li>
                <li>Manage stress through relaxation techniques.</li>
            </ul>
            <h3>Prevention Tips</h3>
            <ul>
                <li>Maintain a healthy weight.</li>
                <li>Be physically active.</li>
                <li>Eat a balanced diet low in refined sugars and high in fiber.</li>
                <li>Stay hydrated and limit sugary beverages.</li>
                <li>Regularly monitor your health and consult with your doctor.</li>
            </ul>
        </section>

        <section class="resources">
            <h2>Additional Resources</h2>
            <p>For more information on managing hypertension and diabetes, visit the following resources:</p>
            <ul class="resource-list">
                <li><a href="https://www.cdc.gov/diabetes/home/index.html" target="_blank">Centers for Disease Control and Prevention (CDC) - Diabetes</a></li>
                <li><a href="https://www.nhlbi.nih.gov/health-topics/high-blood-pressure" target="_blank">National Heart, Lung, and Blood Institute - Hypertension</a></li>
            </ul>
        </section>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> SKSU Clinic. All Rights Reserved.</p>
    </footer>
</body>
</html>
