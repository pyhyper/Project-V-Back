<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch Tập Gym: Xô & Ngực</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <!-- Babel -->
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; }
        .tab-transition { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .card-hover:hover { transform: translateY(-4px); }
    </style>
</head>
<body>
    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        // Dữ liệu bài tập
        const workoutData = {
            'T2': {
                name: 'Thứ 2 – Pull A: Lat width',
                description: 'Tập trung vào độ rộng của cơ xô (Lat width).',
                exercises: [
                    {
                        name: 'One-arm Lat Pulldown (Quan Trọng)',
                        sets: '4 hiệp (Nặng - Tập trung Lat width)',
                        image: 'img_one_arm_cable_pulldown.png',
                        tips: [
                            'BÀI ƯU TIÊN SỐ 1: <strong>Chọn mức tạ nặng (6-10 reps)</strong> để tập trung mở rộng xô (V-taper).',
                            'Ngồi thẳng lưng, gồng chặt cơ trọng tâm (core).',
                            '<strong>Kéo cùi chỏ hướng thẳng xuống hông và hơi ép vào trong.</strong>',
                            'Thả cáp chậm và kiểm soát (eccentric) để giãn tối đa cơ xô.'
                        ]
                    },
                    {
                        name: 'Neutral Pulldown',
                        sets: '3 - 4 hiệp (Teres Major & Lats)',
                        image: 'img_neutral_pulldown.png',
                        tips: [
                            'Sử dụng tay cầm chữ V hoặc thanh cầm song song (neutral grip).',
                            'Ưỡn ngực lên cao, giữ lưng dưới thẳng tự nhiên.',
                            'Kéo tạ chạm ngực, <strong>tuyệt đối KHÔNG nhún vai</strong> để tránh ăn vào Trap (cầu vai).',
                            'Tập trung cảm nhận nhóm cơ Teres Major (ngay dưới nách) và Xô.'
                        ]
                    },
                    {
                        name: 'Straight-arm Pulldown',
                        sets: '3 hiệp',
                        image: 'Straight-arm Pulldown.png',
                        tips: [
                            'Hơi cong cùi chỏ (khóa khớp) và giữ nguyên góc độ tay trong suốt bài tập.',
                            'Dùng cơ xô ấn thanh đòn (hoặc dây thừng) xuống sát đùi.',
                            'Tập trung ép mạnh xô ở điểm cuối, không dùng lực của vai/cầu vai.',
                            'Kiểm soát khi thả thanh đòn lên qua đầu để cảm nhận xô bị kéo giãn.'
                        ]
                    },
                    {
                        name: 'Row (Tùy chọn tạ đơn/máy)',
                        sets: '3 hiệp',
                        image: 'img_row.png',
                        tips: [
                            'Giữ lưng thẳng, song song hoặc tạo góc 45 độ so với sàn.',
                            'Kéo tạ hướng về phía rốn hoặc bụng dưới, hạn chế kéo cao để tránh trap.',
                            'Ép chặt hai bả vai vào nhau ở điểm co cơ cao nhất.',
                            'Thả tạ xuống hít vào, kéo lên thở ra.'
                        ]
                    }
                ]
            },
            'T4': {
                name: 'Thứ 4 – Chest & Triceps',
                description: 'Tập trung phát triển toàn diện cơ ngực và tay sau.',
                exercises: [
                    {
                        name: 'Bench Press',
                        sets: '3 - 4 hiệp',
                        image: 'img_bench_press.png',
                        tips: [
                            'Siết chặt bả vai (retract scapula) ghim xuống ghế để bảo vệ khớp vai.',
                            'Cùi chỏ mở một góc khoảng 45 - 60 độ so với mạn sườn, không dang ngang 90 độ.',
                            'Hạ thanh đòn từ từ chạm phần ngực dưới/giữa, đẩy lên dứt khoát.',
                            'Bàn chân đạp chặt xuống sàn tạo điểm tựa vững chắc.'
                        ]
                    },
                    {
                        name: 'Incline Press',
                        sets: '3 - 4 hiệp',
                        image: 'img_incline_press.png',
                        tips: [
                            'Điều chỉnh ghế dốc khoảng 30 - 45 độ (không để quá cao sẽ ăn vào vai trước).',
                            'Đẩy tạ theo một đường thẳng vuông góc với mặt sàn.',
                            'Tập trung cảm nhận lực ở phần ngực trên (upper chest).',
                            'Hạ tạ có kiểm soát để kéo giãn cơ ngực.'
                        ]
                    },
                    {
                        name: 'Pec Deck Fly',
                        sets: '3 hiệp',
                        image: 'img_pec_deck_fly.png',
                        tips: [
                            'Điều chỉnh ghế ngồi sao cho tay cầm ngang với ngực giữa.',
                            'Hơi gập nhẹ khuỷu tay và cố định góc này (tưởng tượng như đang ôm một cái cây to).',
                            'Ép ngực vào nhau ở điểm giữa, giữ lại 1 giây để tăng độ co thắt (squeeze).',
                            'Ưỡn ngực trong suốt quá trình chuyển động, mở tay có kiểm soát.'
                        ]
                    },
                    {
                        name: 'Triceps (Pushdown / Extension)',
                        sets: '3 hiệp',
                        image: 'img_triceps_pushdown.png',
                        tips: [
                            'Khóa chặt cùi chỏ sát vào mạn sườn, không vung vẩy cùi chỏ lên xuống.',
                            'Chỉ cử động phần cẳng tay từ khuỷu tay trở xuống.',
                            'Nhấn hết cỡ xuống (hoặc duỗi hết cỡ) để gồng cứng tay sau.',
                            'Kiểm soát tạ khi đi lên (eccentric).'
                        ]
                    }
                ]
            },
            'T6': {
                name: 'Thứ 6 – Pull B: Back thickness',
                description: 'Tập trung vào độ dày của cơ lưng (Back thickness).',
                exercises: [
                    {
                        name: 'Chest-Supported Row (iFocus)',
                        sets: '4 hiệp (Nặng - Tập trung Rhomboid)',
                        image: 'img_chest_supported_row.png',
                        tips: [
                            'BÀI ƯU TIÊN SỐ 2: <strong>Ép chặt lồng ngực vào đệm ghế</strong> để triệt tiêu hoàn toàn quán tính.',
                            'Tập trung 100% vào cơ lưng giữa (Mid-back/Rhomboid) bằng cách <strong>ép chặt bả vai vào nhau ở đỉnh.</strong>',
                            'Sử dụng mức tạ nặng (8-10 reps), kéo cùi chỏ ra sau hết biên độ.',
                            'Thả tạ chậm tới khi tay duỗi thẳng để kéo giãn cơ lưng.'
                        ]
                    },
                    {
                        name: 'Seated Cable Row',
                        sets: '3 - 4 hiệp',
                        image: 'img_row.png',
                        tips: [
                            'Ngồi với lưng hơi thẳng, không ngả người tới trước hoặc ra sau quá 15 độ.',
                            'Kéo cáp về phía phần rốn hoặc bụng dưới.',
                            'QUAN TRỌNG: <strong>Giữ vai thấp, tuyệt đối không rụt cổ hay nhô vai lên</strong> để tránh ăn vào Trap.',
                            'Khi nhả cáp, để bả vai hơi giãn về trước tự nhiên.'
                        ]
                    },
                    {
                        name: 'One-arm Row (Tạ đơn/Máy)',
                        sets: '3 hiệp',
                        image: 'img_one_arm_row.png',
                        tips: [
                            'Giữ thân người ổn định, lưng phẳng song song với sàn.',
                            'Kéo tạ từ dưới lên, đưa cùi chỏ sát mạn sườn và hướng về hông.',
                            'Hạn chế vặn mình nâng hông lên quá cao ở đỉnh chuyển động.',
                            'Tập trung cảm nhận phần Xô dưới.'
                        ]
                    },
                    {
                        name: 'Lat Pulldown',
                        sets: '2 - 3 hiệp',
                        image: 'img_lat_pulldown.png',
                        tips: [
                            'Tay cầm rộng hơn vai một chút (Wide grip) để kích thích tối đa Lat width.',
                            'Kéo thanh đòn xuống ngực trên, hướng cùi chỏ chỉ thẳng xuống sàn.',
                            'Giữ bả vai chìm xuống (depress scapula), không nhún vai.',
                            'Cảm nhận độ giãn cơ xô khi thả thanh đòn đi lên.'
                        ]
                    }
                ]
            },
            'CN': {
                name: 'Chủ nhật – Pull C nhẹ: Lat specialization',
                description: 'Ngày tập cô lập và chuyên sâu nhẹ nhàng cho xô và vai sau.',
                exercises: [
                    {
                        name: 'One-arm Cable Pulldown',
                        sets: '3 hiệp',
                        image: 'img_one_arm_cable_pulldown.png',
                        tips: [
                            'Tập trung vào "Mind-Muscle Connection" (Cảm nhận cơ bắp) với mức tạ nhẹ.',
                            'Có thể ngồi quỳ 1 gối (half-kneeling) để tăng độ giãn xô.',
                            'Xoay nhẹ cổ tay khi kéo xuống (từ úp sang ngửa) có thể giúp co cơ xô tốt hơn.',
                            'Thực hiện chuyển động chậm và có kiểm soát.'
                        ]
                    },
                    {
                        name: 'Straight-arm Pulldown',
                        sets: '3 hiệp',
                        image: 'Straight-arm Pulldown.png',
                        tips: [
                            'Sử dụng mức tạ nhẹ hơn so với thứ 2.',
                            'Tập trung bơm máu (pump) vào cơ xô bằng cách thực hiện số rep cao (12-15 reps).',
                            'Luôn giữ gồng cơ xô ngay cả ở điểm cao nhất của chuyển động.',
                            'Hít thở đều đặn.'
                        ]
                    },
                    {
                        name: 'Dumbbell Pullover',
                        sets: '2 - 3 hiệp',
                        image: 'img_dumbell_pullover_v3.png',
                        tips: [
                            'Nằm ngang qua ghế băng phẳng (chỉ đặt phần vai và lưng trên lên ghế) hoặc nằm dọc theo ghế.',
                            'Hai tay nắm lấy 1 quả tạ đơn, khuỷu tay hơi gập nhẹ và khóa chặt góc độ đó.',
                            'Hạ tạ ra sau đầu cho đến khi cảm nhận độ giãn sâu ở phần xô và ngực.',
                            'Sử dụng cơ xô để kéo tạ ngược trở lại vị trí ban đầu trên ngực.'
                        ]
                    },
                    {
                        name: 'Rear Delt (Vai sau)',
                        sets: '2 - 3 hiệp',
                        image: 'img_rear_delt_v2.png',
                        tips: [
                            'Có thể dùng máy Reverse Pec Deck hoặc Face Pull với cáp.',
                            'Tập với mức tạ nhẹ, số rep từ 15-20.',
                            'Kéo khuỷu tay ra sau, giữ tay ngang với vai (không để chỏ rớt xuống thấp).',
                            'Cố gắng tách biệt chuyển động của vai sau với lưng giữa.'
                        ]
                    }
                ]
            }
        };

        const App = () => {
            const [activeTab, setActiveTab] = useState('T2');

            // Cập nhật icon Lucide
            useEffect(() => {
                lucide.createIcons();
            }, [activeTab]);

            const currentWorkout = workoutData[activeTab];

            return (
                <div className="min-h-screen bg-slate-50 pb-12 font-sans">
                    {/* Header */}
                    <header className="bg-slate-900 text-white pt-16 pb-12 px-4 text-center shadow-md relative overflow-hidden">
                        <div className="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4IiBoZWlnaHQ9IjgiPgo8cmVjdCB3aWR0aD0iOCIgaGVpZ2h0PSI4IiBmaWxsPSIjZmZmIj48L3JlY3Q+CjxwYXRoIGQ9Ik0wIDBMOCA4Wk04IDBMMCA4WiIgc3Ryb2tlPSIjMDAwIiBzdHJva2Utd2lkdGg9IjEiPjwvcGF0aD4KPC9zdmc+')]"></div>
                        <div className="relative z-10">
                            <h1 className="text-4xl md:text-5xl font-extrabold mb-4 tracking-tight">Lịch Tập Xô & Ngực - Cá Nhân Tân Đào</h1>
                            <div className="text-slate-300 max-w-3xl mx-auto text-lg md:text-xl font-light space-y-2">
                                <p>Chu kỳ tinh chỉnh đặc biệt: Kiến tạo V-taper hoàn hảo.</p>
                                <div className="inline-block bg-slate-800/80 rounded-lg p-4 mt-2 border border-amber-500/30 text-left text-base">
                                    <p className="text-amber-400 font-semibold mb-2">Mục tiêu ưu tiên:</p>
                                    <p>1. <span className="font-bold text-white">Lat Width (Độ rộng Xô):</span> Ưu tiên #1, tập nặng các bài kéo dọc.</p>
                                    <p>2. <span className="font-bold text-white">Mid-back (Độ dày lưng giữa - Rhomboid):</span> Ưu tiên #2, ép chặt bả vai.</p>
                                    <p>3. <span className="font-bold text-white">Teres Major:</span> Kích thích qua góc kéo rộng và thẳng tay.</p>
                                    <p><span className="text-red-400 font-bold">Lưu ý cực kỳ quan trọng:</span> Hạn chế tối đa Trap (Cầu vai) - Không nhún vai, giữ bả vai thấp để tránh làm thân trên bị "dày cụm" mất dáng V-taper.</p>
                                </div>
                            </div>
                        </div>
                    </header>

                    {/* Anatomy Explained Section */}
                    <div className="max-w-4xl mx-auto px-4 mt-8 mb-4 relative z-20">
                        <div className="bg-gradient-to-r from-slate-800 to-slate-700 rounded-3xl p-6 md:p-8 text-white shadow-lg">
                            <h2 className="text-2xl font-bold mb-4 flex items-center">
                                <i data-lucide="microscope" className="w-6 h-6 mr-3 text-amber-400"></i>
                                Giải Phẫu Cơ Bắp (Anatomy)
                            </h2>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6 text-slate-200">
                                <div className="space-y-4">
                                    <div>
                                        <h3 className="text-amber-400 font-bold text-lg">1. Cơ Xô (Latissimus Dorsi)</h3>
                                        <p className="text-sm">Là nhóm cơ lớn nhất ở lưng. Bài kéo từ trên xuống (Pulldown) giúp phát triển độ rộng (Lat Width), tạo dáng chữ V. Bài kéo ngang (Row) giúp phát triển độ dày lưng.</p>
                                    </div>
                                    <div>
                                        <h3 className="text-amber-400 font-bold text-lg">2. Cơ Ngực (Pectoralis Major)</h3>
                                        <p className="text-sm">Gồm ngực trên, ngực giữa và ngực dưới. Đẩy tạ ghế ngang (Bench Press) nhắm vào toàn bộ ngực, trong khi ghế dốc (Incline) tác động mạnh vào ngực trên.</p>
                                    </div>
                                </div>
                                <div className="space-y-4">
                                    <div>
                                        <h3 className="text-amber-400 font-bold text-lg">3. Cơ Vai Sau (Rear Deltoid)</h3>
                                        <p className="text-sm">Nhóm cơ nhỏ ở mặt sau vai, rất quan trọng để cân bằng tư thế và giúp vai tròn trịa. Thường được kích hoạt trong các bài Row hoặc bài tập cô lập (Reverse Fly).</p>
                                    </div>
                                    <div>
                                        <h3 className="text-amber-400 font-bold text-lg">4. Cơ Tay Sau (Triceps Brachii)</h3>
                                        <p className="text-sm">Chiếm 2/3 khối lượng bắp tay. Đóng vai trò là cơ phụ trợ trong tất cả các bài đẩy ngực (Press). Các bài kéo cáp (Pushdown) giúp cô lập phát triển nhóm cơ này.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
                        {/* Tabs Navigation */}
                        <div className="flex flex-wrap justify-center gap-3 md:gap-4 mb-12">
                            {[
                                { id: 'T2', label: 'Thứ 2', desc: 'Pull A (Lat Width)' },
                                { id: 'T4', label: 'Thứ 4', desc: 'Chest & Triceps' },
                                { id: 'T6', label: 'Thứ 6', desc: 'Pull B (Back Thick)' },
                                { id: 'CN', label: 'Chủ nhật', desc: 'Pull C (Spec)' }
                            ].map((tab) => (
                                <button
                                    key={tab.id}
                                    onClick={() => setActiveTab(tab.id)}
                                    className={`tab-transition flex flex-col items-center py-3 px-6 rounded-2xl border-2 font-medium shadow-sm hover:shadow-md w-[calc(50%-0.5rem)] sm:w-auto ${
                                        activeTab === tab.id 
                                        ? 'bg-slate-900 border-slate-900 text-white transform -translate-y-1' 
                                        : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300 hover:bg-slate-50'
                                    }`}
                                >
                                    <span className="text-lg font-bold">{tab.label}</span>
                                    <span className={`text-xs md:text-sm mt-1 ${activeTab === tab.id ? 'text-slate-300' : 'text-slate-500'}`}>
                                        {tab.desc}
                                    </span>
                                </button>
                            ))}
                        </div>

                        {/* Workout Header */}
                        <div className="mb-10 text-center bg-white p-8 rounded-3xl shadow-sm border border-slate-200/60 max-w-4xl mx-auto">
                            <h2 className="text-2xl md:text-3xl font-extrabold text-slate-800 mb-3">
                                {currentWorkout.name}
                            </h2>
                            <p className="text-slate-500 text-lg">
                                {currentWorkout.description}
                            </p>
                        </div>

                        {/* Exercises Grid */}
                        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
                            {currentWorkout.exercises.map((exercise, index) => (
                                <div key={index} className="card-hover bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                                    {/* Image Section */}
                                    <div className="relative h-72 md:h-80 bg-slate-50 flex items-center justify-center p-6 border-b border-slate-100">
                                        <img 
                                            src={exercise.image} 
                                            alt={exercise.name} 
                                            className="max-w-full max-h-full object-contain drop-shadow-md rounded-lg"
                                            onError={(e) => {e.target.src = 'https://placehold.co/600x400/e2e8f0/94a3b8?text=Image+Not+Found'}}
                                        />
                                        <div className="absolute top-4 left-4 bg-red-50/95 backdrop-blur px-3 py-1.5 rounded-full font-bold text-red-600 shadow-sm flex items-center gap-2 text-xs border border-red-100">
                                            <div className="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                                            Cơ mục tiêu (Đỏ)
                                        </div>
                                        <div className="absolute top-4 right-4 bg-white/95 backdrop-blur px-4 py-1.5 rounded-full font-bold text-slate-700 shadow-sm flex items-center gap-2 text-sm border border-slate-200">
                                            <i data-lucide="dumbbell" className="w-4 h-4 text-slate-500"></i>
                                            {exercise.sets}
                                        </div>
                                    </div>

                                    {/* Content Section */}
                                    <div className="p-6 md:p-8 flex-grow">
                                        <div className="flex items-start justify-between mb-6 pb-6 border-b border-slate-100">
                                            <h3 className="text-xl md:text-2xl font-bold text-slate-800 leading-tight">
                                                <span className="text-slate-400 mr-2">0{index + 1}.</span>
                                                {exercise.name}
                                            </h3>
                                        </div>
                                        
                                        <div>
                                            <h4 className="flex items-center text-sm font-bold text-amber-600 mb-4 uppercase tracking-wider">
                                                <i data-lucide="alert-triangle" className="w-4 h-4 mr-2"></i>
                                                Lưu ý kỹ thuật
                                            </h4>
                                            <ul className="space-y-4">
                                                {exercise.tips.map((tip, tipIdx) => (
                                                    <li key={tipIdx} className="flex items-start text-slate-600">
                                                        <i data-lucide="check" className="w-5 h-5 mr-3 text-emerald-500 flex-shrink-0 mt-0.5 font-bold"></i>
                                                        <span className="leading-relaxed" dangerouslySetInnerHTML={{ __html: tip }}></span>
                                                    </li>
                                                ))}
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                    
                    {/* Footer */}
                    <footer className="text-center mt-20 pt-8 text-slate-500 border-t border-slate-200 max-w-4xl mx-auto px-4 text-sm">
                        <div className="flex justify-center items-center gap-2 mb-2">
                            <i data-lucide="info" className="w-4 h-4"></i>
                            <span className="font-semibold text-slate-600">Khuyến cáo an toàn:</span>
                        </div>
                        <p>Luôn khởi động kỹ các khớp vai, cổ tay và làm nóng cơ thể 10-15 phút trước khi bắt đầu bài tập chính.</p>
                    </footer>
                </div>
            );
        };

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<App />);
    </script>
</body>
</html>