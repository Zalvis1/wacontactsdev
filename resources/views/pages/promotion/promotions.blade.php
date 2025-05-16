<html>
 <head>
  <title>
   Inactive Listings
  </title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
   body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #333333;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: #ffffff;
            border-bottom: 1px solid #e0e0e0;
        }
        .header img {
            border-radius: 50%;
            width: 50px;
            height: 50px;
        }
        .header .greeting {
            display: flex;
            align-items: center;
        }
        .header .greeting span {
            margin-left: 10px;
            font-size: 18px;
            font-weight: bold;
        }
        .header .points {
            background-color: #34c759;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 16px;
        }
        .tabs {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        .tabs button {
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
        }
        .tabs .active {
            background-color: #ffffff;
            color: #333333;
        }
        .tabs .inactive {
            background-color: #ff6f00;
            color: #ffffff;
        }
        .content {
            text-align: center;
            margin-top: 50px;
        }
        .content img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #f0f0f0;
        }
        .content h2 {
            font-size: 20px;
            margin: 20px 0;
        }
        .content p {
            font-size: 14px;
            color: #666666;
        }
        .footer {
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 10px 0;
            border-top: 1px solid #e0e0e0;
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #ffffff;
        }
        .footer .icon {
            text-align: center;
            color: #666666;
        }
        .footer .icon i {
            font-size: 24px;
        }
        .footer .icon span {
            display: block;
            font-size: 12px;
        }
        .footer .icon.active {
            color: #ff6f00;
        }
  </style>
 </head>
 <body>
  <div class="header">
   <div class="greeting">
    <img alt="User avatar" height="50" src="https://storage.googleapis.com/a1aa/image/ZMx9tbrl4X5HIhsWYNezLiPI2fLTheczygrWLLr0YwqTQS0nA.jpg" width="50"/>
    <span>
     Hi, Dara
    </span>
   </div>
   <div class="points">
    <i class="fas fa-envelope">
    </i>
    35 P
   </div>
  </div>
  <div class="tabs">
   <button class="active">
    Active Listings
   </button>
   <button class="inactive">
    Inactive Listings
   </button>
  </div>
  <div class="content">
   <img alt="Inactive listing icon" height="100" src="https://storage.googleapis.com/a1aa/image/Og2MfDhr2yWtVaeyE8Q9DVBHOTGQYkjrfqKiuAhzWRoQQS0nA.jpg" width="100"/>
   <h2>
    You don't have any Inactive Listing
   </h2>
   <p>
    Want to get more views and addups? List your profile start getting friends! Every time someone adds you, points will be deducted
   </p>
  </div>
  <div class="footer">
   <div class="icon">
    <i class="fas fa-home">
    </i>
    <span>
     Explore
    </span>
   </div>
   <div class="icon">
    <i class="fas fa-coins">
    </i>
    <span>
     Points
    </span>
   </div>
   <div class="icon active">
    <i class="fas fa-list">
    </i>
    <span>
     Listing
    </span>
   </div>
   <div class="icon">
    <i class="fas fa-user">
    </i>
    <span>
     Profile
    </span>
   </div>
  </div>
 </body>
</html>

