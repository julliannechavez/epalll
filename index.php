<?php
session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'Super Admin' || $_SESSION['role'] === 'Manager') {
        header("Location: admin/dashboard.php");
        exit();
    } elseif ($_SESSION['role'] === 'Security') {
        header("Location: security/dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The John Hay Hotels at Camp John Hay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        :root {
            --manor-navy: #1a365d;
            --manor-gold: #c5a059;
            --manor-gold-light: #e2c999;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f3f1eb; 
            background-image: url('https://www.transparenttextures.com/patterns/natural-paper.png');
        }
        
        .gold-frame {
            border: 8px solid #c5a059;
            border-image: linear-gradient(to bottom, #e2c999, #c5a059, #8a6d3b) 1;
            box-shadow: 0 15px 35px rgba(0,0,0,0.12), inset 0 0 20px rgba(0,0,0,0.05);
            background: white;
            position: relative;
            transition: transform 0.4s ease;
        }

        .gold-frame:hover { transform: translateY(-10px); }

        .ribbon-header {
            background: var(--manor-navy);
            color: white;
            padding: 10px 30px;
            position: relative;
            margin-top: -25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            clip-path: polygon(10% 0%, 90% 0%, 100% 50%, 90% 100%, 10% 100%, 0% 50%);
            width: 110%;
            margin-left: -5%;
        }

        .gold-divider {
            height: 2px;
            background: linear-gradient(to right, transparent, var(--manor-gold), transparent);
            width: 80%;
            margin: 20px 0;
        }

        .btn-premium {
            background: linear-gradient(135deg, var(--manor-navy) 0%, #2a4a7d 100%);
            transition: all 0.3s ease;
            border: 1px solid var(--manor-gold);
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }

        .btn-premium:hover {
            background: var(--manor-gold);
            box-shadow: 0 8px 20px rgba(197, 160, 89, 0.4);
        }

        /* Services Modal Styling */
        #servicesModal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(26, 54, 93, 0.8);
            backdrop-filter: blur(8px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-card {
            background: white;
            width: 100%;
            max-width: 650px;
            border-radius: 20px;
            border: 4px solid var(--manor-gold);
            padding: 40px;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body class="text-slate-800 flex flex-col min-h-screen relative selection:bg-yellow-200">

    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b-2 border-yellow-700/10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-4">
                    <img src="https://i.ibb.co/Q3bcVzzm/LOGO.png" alt="Logo" class="h-20 w-20 object-contain">
                    <span class="text-xl md:text-2xl font-black text-[#1a365d] tracking-tight">The Garden Wing</span>
                    <button onclick="openServices()" class="ml-6 text-slate-500 hover:text-[#1a365d] font-bold text-sm transition uppercase tracking-widest flex items-center gap-2">
                        Services <i class="fas fa-external-link-alt text-[10px]"></i>
                    </button>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="text-slate-600 font-bold text-sm hidden md:block">Hello, <?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
                        <a href="logout.php" class="px-5 py-2 rounded-lg border-2 border-[#1a365d] text-[#1a365d] hover:bg-[#1a365d] hover:text-white transition-all font-bold text-sm">Log Out</a>
                    <?php else: ?>
                        <a href="login.php" class="px-8 py-2.5 rounded-full bg-[#1a365d] text-white hover:bg-[#c5a059] border-2 border-[#c5a059]/20 shadow-lg font-bold transition-all text-sm uppercase tracking-widest">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center text-center px-4 py-16">
        <div class="max-w-6xl w-full">
            <h1 class="text-4xl md:text-6xl font-black text-[#1a365d] mb-6 tracking-tight uppercase leading-tight">
                WELCOME at <br>
                <span class="text-[#1a365d] drop-shadow-sm">The John Hay Hotels </span>
            </h1>
            <p class="text-base md:text-lg text-slate-600 font-medium mb-20 max-w-2xl mx-auto italic">
               The  High in the Cordillera mountains, Baguio City remains the country’s Summer Capital, a destination where pine scented air, cool weather, and breathtaking views of the mountains and valleys await. The John Hay Hotels at Camp John Hay is a premier destination for travelers seeking a blend of natural beauty, rich history, and modern luxury in the heart of Baguio City.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-20 px-4">
                <div class="gold-frame p-8 flex flex-col items-center">
                    <div class="ribbon-header"> <h3 class="text-lg font-black uppercase tracking-widest">Employee</h3> </div>
                    <img src="https://i.ibb.co/Q3bcVzzm/LOGO.png" alt="Logo" class="w-24 h-24 my-6 object-contain">
                    <p class="text-xs font-black text-blue-900 mb-1 tracking-widest uppercase">Authorized Staff</p>
                    <div class="gold-divider"></div>
                    <p class="text-sm text-slate-500 mb-8 px-4 font-medium leading-relaxed">Log your daily shift and declare items for a seamless entry.</p>
                    <a href="employee/dashboard.php" class="w-full mt-auto py-3.5 btn-premium text-white rounded-md font-bold text-sm uppercase tracking-widest">Proceed to Entry</a>
                </div>

                <div class="gold-frame p-8 flex flex-col items-center">
                    <div class="ribbon-header"> <h3 class="text-lg font-black uppercase tracking-widest">OJT Trainee</h3> </div>
                    <div class="w-24 h-24 my-6 flex items-center justify-center border-4 border-yellow-600/30 rounded-full bg-slate-50 shadow-inner">
                        <i class="fas fa-graduation-cap text-5xl text-[#1a365d]"></i>
                    </div>
                    <p class="text-xs font-black text-blue-900 mb-1 tracking-widest uppercase">Training Program</p>
                    <div class="gold-divider"></div>
                    <p class="text-sm text-slate-500 mb-8 px-4 font-medium leading-relaxed">On-the-job trainees can log their attendance and declare items here.</p>
                    <a href="ojt/selection.php" class="w-full mt-auto py-3.5 btn-premium text-white rounded-md font-bold text-sm uppercase tracking-widest">Proceed to Entry</a>
                </div>

                <div class="gold-frame p-8 flex flex-col items-center">
                    <div class="ribbon-header"> <h3 class="text-lg font-black uppercase tracking-widest">Visitor</h3> </div>
                    <div class="w-24 h-24 my-6 flex items-center justify-center border-4 border-yellow-600/30 rounded-full bg-slate-50 shadow-inner">
                        <i class="fas fa-user-friends text-5xl text-[#1a365d]"></i>
                    </div>
                    <p class="text-xs font-black text-blue-900 mb-1 tracking-widest uppercase">Guest Access</p>
                    <div class="gold-divider"></div>
                    <p class="text-sm text-slate-500 mb-8 px-4 font-medium leading-relaxed">All visitors must declare their items before entering the premises.</p>
                    <a href="visitor/selection.php" class="w-full mt-auto py-3.5 btn-premium text-white rounded-md font-bold text-sm uppercase tracking-widest">Proceed to Entry</a>
                </div>
            </div>
        </div>
    </main>

    <div id="servicesModal" onclick="closeServices()">
        <div class="modal-card" onclick="event.stopPropagation()">
            <button onclick="closeServices()" class="absolute top-6 right-6 text-slate-400 hover:text-[#1a365d]">
                <i class="fas fa-times text-2xl"></i>
            </button>
            
            <h2 class="text-3xl font-black text-[#1a365d] mb-8 border-b-4 border-[#c5a059] inline-block pb-2 uppercase tracking-tighter">What is the Services?</h2>
            
            <div class="space-y-6 text-left">
                <div class="flex items-start gap-4 p-3 hover:bg-slate-50 rounded-xl transition">
                    <div class="text-[#c5a059] text-xl mt-1"><i class="fas fa-id-badge"></i></div>
                    <div><p class="text-sm font-bold text-[#1a365d] uppercase tracking-wide">Visitor Management</p>
                    <p class="text-xs text-slate-500">Digital check-in for guests and external contractors.</p></div>
                </div>
                <div class="flex items-start gap-4 p-3 hover:bg-slate-50 rounded-xl transition">
                    <div class="text-[#c5a059] text-xl mt-1"><i class="fas fa-clock"></i></div>
                    <div><p class="text-sm font-bold text-[#1a365d] uppercase tracking-wide">Staff & OJT Logging</p>
                    <p class="text-xs text-slate-500">Entry tracking for employees and trainees (OJT).</p></div>
                </div>
                <div class="flex items-start gap-4 p-3 hover:bg-slate-50 rounded-xl transition">
                    <div class="text-[#c5a059] text-xl mt-1"><i class="fas fa-clipboard-list"></i></div>
                    <div><p class="text-sm font-bold text-[#1a365d] uppercase tracking-wide">Item Declaration</p>
                    <p class="text-xs text-slate-500">Form for declaring valuable equipment or personal property.</p></div>
                </div>
                <div class="flex items-start gap-4 p-3 hover:bg-slate-50 rounded-xl transition">
                    <div class="text-[#c5a059] text-xl mt-1"><i class="fas fa-search"></i></div>
                    <div><p class="text-sm font-bold text-[#1a365d] uppercase tracking-wide">Real-Time Monitoring</p>
                    <p class="text-xs text-slate-500">Audit logs for all system activities and entries.</p></div>
                </div>
                <div class="flex items-start gap-4 p-3 hover:bg-slate-50 rounded-xl transition">
                    <div class="text-[#c5a059] text-xl mt-1"><i class="fas fa-coins"></i></div>
                    <div><p class="text-sm font-bold text-[#1a365d] uppercase tracking-wide">Financial Ledger</p>
                    <p class="text-xs text-slate-500">Tip history and financial record transparency.</p></div>
                </div>
            </div>
        </div>
    </div>

<footer class="bg-[#1a365d] text-white py-12 relative z-10 mt-auto border-t-8 border-[#c5a059]">
        <div class="max-w-7xl mx-auto px-4 flex flex-col items-center text-center">
            <div class="mb-6 bg-white p-0 rounded-full border-4 border-[#c5a059] shadow-2xl transform -translate-y-16 flex items-center justify-center overflow-hidden" style="width: 100px; height: 100px;">
                <img src="https://i.ibb.co/Q3bcVzzm/LOGO.png" alt="Logo" class="w-full h-full object-cover">
            </div>
            <div class="font-black text-xs tracking-[0.3em] uppercase opacity-90 -mt-8">
                &copy; <?php echo date("Y"); ?> The John Hay Hotels Garden Wing Management Information System.All RIGHTS RESERVED.
            </div>
        </div>
    </footer>

    <script>
        function openServices() { document.getElementById('servicesModal').style.display = 'flex'; }
        function closeServices() { document.getElementById('servicesModal').style.display = 'none'; }
    </script>
</body>
</html>
