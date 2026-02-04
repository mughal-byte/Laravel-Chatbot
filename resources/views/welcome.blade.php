<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Home Page with Chatbox</title>
</head>
<body style="min-height: 100vh; background: #f4f4f4; font-family: 'Segoe UI', Tahoma, sans-serif; padding: 50px 20px;">
    
    <!-- Main Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 100px; text-align: center;">
                    <h1 class="mb-3">Welcome to My Home Page</h1>
                    <p class="mb-4">Yahan aapka main content hoga, jaise text, images, ya koi info.</p>
                    <img src="vector.png" alt="Home Image" style="width: 100px; border-radius: 10px; transition: transform 0.3s ease;">
                </div>
                
                <!-- Inline chatbox inside content -->
                
            </div>
        </div>
    </div>

    <!-- Floating chat button -->
    <div id="chatButton" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.2); cursor: pointer; z-index: 1000;" onclick="openProductExpert()">
        <img src="Vector.png" alt="Chat Icon" style="width: 40px; height: 40px;">
    </div>

    <!-- First chatbox (floating) -->
    <div id="chatbox" style="display: none; position: fixed; bottom: 20px; right: 30px; width: 320px; background: #fff; border-radius: 16px; padding: 24px 20px 32px; box-shadow: 0 20px 50px rgba(0,0,0,0.25); z-index: 1000;">
        <div class="d-flex mb-3">
            <img src="https://i.pravatar.cc/100?img=12" style="width: 42px; height: 42px; border-radius: 50%; border: 2px solid #fff; margin-right: -10px;">
            <img src="https://i.pravatar.cc/100?img=32" style="width: 42px; height: 42px; border-radius: 50%; border: 2px solid #fff; margin-right: -10px;">
            <img src="https://i.pravatar.cc/100?img=45" style="width: 42px; height: 42px; border-radius: 50%; border: 2px solid #fff; margin-right: -10px;">
            <div style="position: relative;">
                <img src="https://i.pravatar.cc/100?img=8" style="width: 42px; height: 42px; border-radius: 50%; border: 2px solid #fff;">
            </div>
        </div>
        <h1 style="font-size: 22px; margin-bottom: 20px; text-align: start;">Hello 👋</h1>
        <div style="font-size: 14px; color: #666; margin-bottom: 20px; text-align: center;">Welcome to ChatBot!</div>
        <div style="font-size: 14px; color: #777; margin-bottom: 30px; text-align: start;">Sign up free or talk with our product experts.</div>
        <button class="w-100 mb-2" style="padding: 12px; border-radius: 10px; border: none; background: #ef4444; color: #fff; font-size: 15px; font-weight: 600;">Free Trial</button>
        <button class="w-100" style="padding: 12px; border-radius: 10px; border: none; background: #111827; color: #fff; font-size: 15px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px;" onclick="openProductExpert()">💬 Product Expert</button>
    </div>

    <!-- Second chat page -->
    <div id="chatPage" style="display: none; width: 375px; height: 620px; background: linear-gradient(180deg, #9e9e9e 0%, #cfcfcf 35%, #eeeeee 70%, #f7f7f7 100%); border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); flex-direction: column; overflow: hidden; position: fixed; bottom: 10px; right: 30px; z-index: 1100;">
        <div style="font-size: 28px; position: relative; padding: 34px 20px 18px; font-weight: 700; color: #111; display: flex; justify-content: space-between; align-items: center;">
            <span style="position: absolute; top: 12px; right: 16px; font-size: 26px; cursor: pointer; opacity: 0.6;" onclick="minimizeChat()"><span class="material-symbols-outlined">remove</span></span>
            <div style="font-size: 45px; font-weight: 700; color: #111; margin-top: 25px; margin-left: 5px;">Chat with us!</div>
        </div>
        
        <div style="flex: 1; padding: 16px; display: flex; flex-direction: column; gap: 16px; overflow-y: auto;">
            <div style="background: #fff; border-radius: 22px; padding: 18px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: inline-flex; flex-direction: column; gap: 18px; width: auto; max-width: 100%;">
                <div class="d-flex gap-3 align-items-start">
                    <div style="position: relative; width: 85px; height: 44px; background: #000; border-radius: 100%; display: flex; align-items: center; justify-content: center;">
                        <img src="Vector.png" alt="Chat Icon" style="width: 22px; height: 22px;">
                        <span style="position: absolute; top: -1px; right: 3px; width: 12px; height: 12px; background: #22c55e; border-radius: 50%; border: 2px solid #fff;"></span>
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 600; color: #111; margin-bottom: 6px;">Text Support</div>
                        <div style="font-size: 13px; color: #555; line-height: 1.5;">Automate conversations and delight customers with our intelligent ChatBot solution...</div>
                    </div>
                </div>
                <button class="w-100" style="background: #000; color: #fff; border: none; padding: 14px; border-radius: 14px; font-size: 15px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;" onclick="openFullChat()">
                    Let's Chat <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
            
            <div style="background: #fff; border-radius: 18px; padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 8px 24px rgba(0,0,0,0.08); cursor: pointer;">
                <div class="d-flex align-items-center gap-2">
                    <span><i class="fa-solid fa-gear"></i></span>
                    <span style="font-size: 14px; font-weight: 500; color: #111;">System Status</span>
                </div>
                <span><i class="fa-solid fa-arrow-right"></i></span>
            </div>
        </div>
        
        <div style="height: 70px; width: 330px; margin-left: 22px; border-radius: 25px; margin-bottom: 12px; border: 1px solid #ccc; box-shadow: 0 4px 12px rgba(0,0,0,0.1); display: flex; justify-content: space-around; align-items: center; background: #fff;">
            <div class="text-center" style="cursor: pointer; padding: 8px;">
                <img src="https://cdn-icons-png.flaticon.com/512/25/25694.png" style="width: 20px; height: 20px; margin-bottom: 4px;"><br>
                <span style="font-size: 12px; color: #555;">Home</span>
            </div>
            <div class="text-center" style="cursor: pointer; padding: 8px;" onclick="openFullChat()">
                <img src="Vector1.png" style="width: 20px; height: 20px; margin-bottom: 4px;"><br>
                <span style="font-size: 12px; color: #555;">Chats</span>
            </div>
        </div>
        
        <div class="d-flex align-items-center justify-content-center gap-1 mb-2">
            <span style="font-size: 12px; color: #aaa;">Powered by ChatBot</span>
            <img src="Vector.png" alt="ChatBot Logo" style="width: 12px; height: 12px; opacity: 0.7;">
        </div>
    </div>

    <!-- Third chatbox: conversation view -->
    <div id="fullChat" style="display: none; width: 375px; height: 620px; background: #f7f7f7; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); flex-direction: column; overflow: hidden; position: fixed; bottom: 10px; right: 30px; z-index: 1200;">
        <div style="padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; background: #ffffff; position: relative;">
            <div class="d-flex align-items-center gap-3" style="font-size: 20px; color: #111; cursor: pointer;">
                <span onclick="backToChatPage()"><i class="fa-solid fa-arrow-left"></i></span>
                <span style="cursor: pointer; font-size: 18px; display: inline-flex; align-items: center; justify-content: center; transform: rotate(90deg); color: #555;"><i class="fa-solid fa-ellipsis-vertical"></i></span>
            </div>
            
            <div style="position: absolute; left: 50%; transform: translateX(-50%); cursor: pointer; z-index: 10;" onclick="toggleAssistantText()">
                <div class="support-pill-shell">
                    <div class="support-pill" style="display: inline-flex; flex-direction: column; align-items: flex-start; gap: 6px; padding: 8px 14px; background: #f8fafc; border-radius: 20px; box-shadow: 0 6px 16px rgba(15,23,42,0.12); font-size: 16px; font-weight: 600; margin-top: 80px; width: auto; min-height: 20px; border: 1px solid #e5e7eb; transform: translateY(-35px); animation: pillDropDown 0.45s ease-out forwards; animation-delay: 1.15s;">
                        <div class="support-pill-main d-flex align-items-center gap-2">
                            <div class="support-pill-icon" style="position: relative; width: 28px; height: 29px; border-radius: 999px; background: #111; display: flex; align-items: center; justify-content: center;">
                                <img src="Vector.png" alt="Chat Icon" style="width: 19px; height: 19px;">
                                <span class="support-pill-dot" style="position: absolute; right: -1px; top: -1px; width: 12px; height: 12px; border-radius: 50%; background: #22c55e; border: 2px solid #ffffff;"></span>
                            </div>
                            <div class="support-pill-text d-flex flex-column">
                                <span class="support-pill-title" style="font-size: 15px; font-weight: 600;">Text Support</span>
                            </div>
                        </div>
                        <span class="support-pill-sub" id="assistantSub" style="font-size: 12px; color: #666; margin-top: 2px; margin-left: 40px; opacity: 0; max-height: 0; transform: translateY(10px); overflow: hidden;">AI assistant</span>
                        <div class="support-pill-feedback d-flex align-items-center gap-1" style="opacity: 0; max-height: 0; transform: translateY(6px); overflow: hidden; margin-left: 10px;">
                            <button type="button" class="thumb-up-header" onclick="rateHeaderFeedback('up')" style="border: none; background: #f3f4f6; border-radius: 999px; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; color: #6b7280; cursor: pointer;"><i class="fa-solid fa-thumbs-up" style="font-size: 13px;"></i></button>
                            <button type="button" class="thumb-down-header" onclick="rateHeaderFeedback('down')" style="border: none; background: #f3f4f6; border-radius: 999px; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; color: #6b7280; cursor: pointer;"><i class="fa-solid fa-thumbs-down" style="font-size: 13px;"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex align-items-center gap-3" style="font-size: 20px; color: #111; cursor: pointer;">
                <span onclick="minimizeChat()"><span class="material-symbols-outlined">remove</span></span>
                <span class="close-btn" onclick="openCloseConfirm()" style="font-size: 18px; cursor: pointer; opacity: 0.7;"><i class="fa-solid fa-times"></i></span>
            </div>
        </div>
        
        <div id="conversationBody" style="flex: 1; padding: 12px 16px; overflow-y: auto;">
            <!-- Inline chatbox inside conversation -->
            <div style="background: #fff; border-radius: 16px; padding: 20px 18px 24px; box-shadow: 0 12px 30px rgba(0,0,0,0.1); margin-bottom: 16px;">
                <div class="d-flex mb-3">
                    <img src="https://i.pravatar.cc/100?img=12" style="width: 36px; height: 36px; border-radius: 50%; border: 2px solid #fff; margin-right: -8px; object-fit: cover;">
                    <img src="https://i.pravatar.cc/100?img=32" style="width: 36px; height: 36px; border-radius: 50%; border: 2px solid #fff; margin-right: -8px; object-fit: cover;">
                    <img src="https://i.pravatar.cc/100?img=45" style="width: 36px; height: 36px; border-radius: 50%; border: 2px solid #fff; margin-right: -8px; object-fit: cover;">
                    <div style="position: relative;">
                        <img src="https://i.pravatar.cc/100?img=8" style="width: 36px; height: 36px; border-radius: 50%; border: 2px solid #fff; object-fit: cover;">
                    </div>
                </div>
                <h1 style="font-size: 20px; margin-bottom: 14px; text-align: left;">Hello 👋</h1>
                <div style="font-size: 13px; color: #666; margin-bottom: 12px; text-align: left;">Welcome to ChatBot!</div>
                <div style="font-size: 13px; color: #777; margin-bottom: 18px; text-align: left;">Sign up free or talk with our product experts.</div>
                <button class="w-100 mb-2" style="padding: 10px; border-radius: 10px; border: none; background: #ef4444; color: #fff; font-size: 14px; font-weight: 600;">Free Trial</button>
                <button class="w-100" style="padding: 10px; border-radius: 10px; border: none; background: rgb(174,175,175); color: #fff; font-size: 14px; font-weight: 600;" onclick="openFullChat()">💬 Product Expert</button>
            </div>
        </div>
        
        <div style="border-top: 1px solid #e5e5e5; background: #ffffff; padding: 10px 12px; position: relative;">
            <div class="d-flex align-items-end gap-2" style="padding: 8px 12px; border-radius: 999px; border: 1px solid #ddd; background: #f9fafb;">
                <button class="plus-button" type="button" style="width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; background: #e5e7eb; color: #111827; border: none; cursor: pointer;"><i class="fa-solid fa-plus"></i></button>
                <textarea id="chatInput" class="conversation-input" rows="1" placeholder="Write a message..." style="flex: 1; border: none; outline: none; background: transparent; font-size: 13px; line-height: 1.4; min-height: 32px; max-height: 160px; resize: none; padding: 6px 0;"></textarea>
                <button class="emoji-button" type="button" onclick="toggleEmojiPicker()" style="background: transparent; border: none; cursor: pointer; font-size: 18px; color: #555;"><i class="fa-regular fa-face-smile"></i></button>
                <button class="conversation-send" type="button" onclick="sendMessage()" style="background: #000; color: #fff; border-radius: 999px; border: none; padding: 6px 10px; font-size: 12px; cursor: pointer;"><i class="fa-solid fa-arrow-up"></i></button>
            </div>
            <div id="emojiPicker" style="position: absolute; bottom: 56px; right: 32px; background: #ffffff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); padding: 8px 10px; display: none; gap: 4px; flex-wrap: wrap; max-width: 220px; z-index: 1300;">
                <span onclick="addEmoji('😀')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">😀</span>
                <span onclick="addEmoji('😁')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">😁</span>
                <span onclick="addEmoji('😂')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">😂</span>
                <span onclick="addEmoji('😊')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">😊</span>
                <span onclick="addEmoji('😍')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">😍</span>
                <span onclick="addEmoji('🤔')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">🤔</span>
                <span onclick="addEmoji('👍')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">👍</span>
                <span onclick="addEmoji('🙏')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">🙏</span>
                <span onclick="addEmoji('🎉')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">🎉</span>
                <span onclick="addEmoji('❤️')" style="font-size: 20px; padding: 4px; cursor: pointer; border-radius: 4px;">❤️</span>
            </div>
        </div>
        
        <!-- Close confirmation modal -->
        <div id="closeOverlay" style="position: absolute; inset: 0; background: rgba(0,0,0,0.45); display: none; align-items: center; justify-content: center; border-radius: 24px; z-index: 1400;">
            <div style="width: 320px; max-width: 90%; background: #ffffff; border-radius: 18px; padding: 24px 20px 20px; position: relative; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
                <span class="modal-close-x" onclick="hideCloseConfirm()" style="position: absolute; top: 10px; right: 14px; cursor: pointer; font-size: 18px; color: #9ca3af;"><i class="fa-solid fa-times"></i></span>
                <div style="width: 72px; height: 72px; border-radius: 50%; background: #f3f4f6; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; font-size: 34px; color: #6b7280;">
                    <span class="material-symbols-outlined">logout</span>
                </div>
                <h3 style="font-size: 17px; margin-bottom: 22px; line-height: 1.4; color: #111827;">Do you really want to close<br>the chat?</h3>
                <button class="primary w-100" onclick="confirmCloseChat()" style="padding: 12px 0; border-radius: 999px; border: none; background: #dc2626; color: #ffffff; font-weight: 600; cursor: pointer; font-size: 15px;">Close the Chat</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script>
        // CSS Animation keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes pillDropDown {
                0% { transform: translateY(-24px); opacity: 0; }
                100% { transform: translateY(0); opacity: 1; }
            }
            @keyframes pillIdle {
                0%, 100% { transform: translateY(0); box-shadow: 0 6px 16px rgba(15,23,42,0.12); }
                50% { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(15,23,42,0.2); }
            }
            @keyframes dotPing {
                0% { opacity: 0.8; transform: scale(0.8); }
                70% { opacity: 0; transform: scale(1.4); }
                100% { opacity: 0; transform: scale(1.4); }
            }
            @keyframes typing {
                0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
                40% { transform: translateY(-3px); opacity: 1; }
            }
            .support-pill-shell.ready .support-pill {
                animation: pillIdle 3s ease-in-out infinite;
            }
            .support-pill-shell.ready.open .support-pill {
                animation: none;
            }
            .support-pill-dot::after {
                content: "";
                position: absolute;
                inset: -2px;
                border-radius: inherit;
                border: 2px solid rgba(34, 197, 94, 0.5);
                opacity: 0;
                transform: scale(0.8);
                animation: dotPing 2s infinite;
            }
        `;
        document.head.appendChild(style);

        const CHAT_STATE_KEY = "chat_state";
        const CHAT_MIN_KEY = "chat_minimized";
        const CHAT_MESSAGES_KEY = "chat_messages";

        function hideAllChatViews() {
            document.getElementById("chatPage").style.display = "none";
            document.getElementById("fullChat").style.display = "none";
        }

        function saveChatState(state) {
            localStorage.setItem(CHAT_STATE_KEY, state);
        }

        function getChatState() {
            return localStorage.getItem(CHAT_STATE_KEY);
        }

        function setMinimized(isMin) {
            localStorage.setItem(CHAT_MIN_KEY, isMin ? "1" : "0");
        }

        function isMinimized() {
            return localStorage.getItem(CHAT_MIN_KEY) === "1";
        }

        function openProductExpert() {
            const lastState = getChatState() || "chatPage";
            setMinimized(false);
            if (lastState === "fullChat") {
                openFullChat();
            } else {
                openChatPage();
            }
        }

        function openChatPage() {
            hideAllChatViews();
            const chatPage = document.getElementById("chatPage");
            chatPage.style.display = "flex";
            setTimeout(() => {
                chatPage.style.opacity = "1";
                chatPage.style.transform = "scale(1)";
            }, 10);
            saveChatState("chatPage");
        }

        function minimizeChat() {
            const chatPage = document.getElementById("chatPage");
            const fullChat = document.getElementById("fullChat");

            if (chatPage.style.display === "flex") {
                chatPage.style.opacity = "0";
                chatPage.style.transform = "scale(0.95)";
                setTimeout(() => {
                    chatPage.style.display = "none";
                }, 300);
            }

            if (fullChat.style.display === "flex") {
                fullChat.style.opacity = "0";
                fullChat.style.transform = "scale(0.95)";
                setTimeout(() => {
                    fullChat.style.display = "none";
                }, 300);
            }

            setMinimized(true);
        }

        function openFullChat() {
            const chatPage = document.getElementById("chatPage");
            if (chatPage) {
                chatPage.style.opacity = "0";
                chatPage.style.transform = "scale(0.95)";
                setTimeout(() => {
                    chatPage.style.display = "none";
                }, 10);
            }

            const fullChat = document.getElementById("fullChat");
            fullChat.style.display = "flex";
            setTimeout(() => {
                fullChat.style.opacity = "1";
                fullChat.style.transform = "scale(1)";
            }, 10);

            showInitialAiMessages();
            showAssistantFeedback();
            saveChatState("fullChat");
            setMinimized(false);
        }

        function closeFullChat() {
            const fullChat = document.getElementById("fullChat");
            fullChat.style.opacity = "0";
            fullChat.style.transform = "scale(0.95)";
            setTimeout(() => {
                hideAllChatViews();
                localStorage.removeItem(CHAT_STATE_KEY);
                setMinimized(true);
            }, 300);
        }

        function backToChatPage() {
            const fullChat = document.getElementById("fullChat");
            fullChat.style.opacity = "0";
            fullChat.style.transform = "scale(0.95)";
            setTimeout(() => {
                openChatPage();
            }, 300);
        }

        function renderMessage(msg) {
            const body = document.getElementById("conversationBody");
            if (!body) return;

            if (msg.sender === "ai") {
                const row = document.createElement("div");
                row.className = "chat-ai-row d-flex align-items-end gap-2 mb-2";

                const avatar = document.createElement("div");
                avatar.className = "chat-ai-avatar";
                avatar.style.width = "32px";
                avatar.style.height = "32px";
                avatar.style.borderRadius = "50%";
                avatar.style.background = "#111827";
                avatar.style.display = "flex";
                avatar.style.alignItems = "center";
                avatar.style.justifyContent = "center";
                avatar.style.overflow = "hidden";
                
                const img = document.createElement("img");
                img.src = "Vector.png";
                img.alt = "AI";
                img.style.width = "18px";
                img.style.height = "18px";
                avatar.appendChild(img);

                const bubble = document.createElement("div");
                bubble.className = "chat-bubble ai";
                bubble.style.display = "inline-block";
                bubble.style.maxWidth = "80%";
                bubble.style.padding = "8px 12px";
                bubble.style.margin = "0";
                bubble.style.background = "#f3f4f6";
                bubble.style.color = "#111827";
                bubble.style.borderRadius = "16px";
                bubble.style.borderBottomLeftRadius = "4px";
                bubble.style.fontSize = "13px";
                bubble.style.lineHeight = "1.4";
                bubble.textContent = msg.text;

                row.appendChild(avatar);
                row.appendChild(bubble);
                body.appendChild(row);
            } else {
                const bubble = document.createElement("div");
                bubble.className = "chat-bubble user";
                bubble.style.display = "block";
                bubble.style.marginLeft = "auto";
                bubble.style.textAlign = "right";
                bubble.style.maxWidth = "80%";
                bubble.style.width = "fit-content";
                bubble.style.padding = "8px 12px";
                bubble.style.marginBottom = "8px";
                bubble.style.background = "#111827";
                bubble.style.color = "#ffffff";
                bubble.style.borderRadius = "16px";
                bubble.style.borderBottomRightRadius = "4px";
                bubble.style.fontSize = "13px";
                bubble.style.lineHeight = "1.4";
                bubble.textContent = msg.text;
                body.appendChild(bubble);
            }
            body.scrollTop = body.scrollHeight;
        }

        let sessionUserMessages = 0;

        function loadMessages() {
            try {
                const raw = localStorage.getItem(CHAT_MESSAGES_KEY) || "[]";
                const messages = JSON.parse(raw);
                messages.forEach(renderMessage);
            } catch (e) {
                console.error("Failed to load messages", e);
            }
        }

        function sendMessage() {
            const input = document.getElementById("chatInput");
            const message = input.value.trim();
            if (!message) return;

            const conversationBody = document.getElementById("conversationBody");

            const userBubble = document.createElement("div");
            userBubble.className = "chat-bubble user";
            userBubble.style.display = "block";
            userBubble.style.marginLeft = "auto";
            userBubble.style.textAlign = "right";
            userBubble.style.maxWidth = "80%";
            userBubble.style.width = "fit-content";
            userBubble.style.padding = "8px 12px";
            userBubble.style.marginBottom = "8px";
            userBubble.style.background = "#111827";
            userBubble.style.color = "#ffffff";
            userBubble.style.borderRadius = "16px";
            userBubble.style.borderBottomRightRadius = "4px";
            userBubble.style.fontSize = "13px";
            userBubble.style.lineHeight = "1.4";
            userBubble.textContent = message;
            conversationBody.appendChild(userBubble);
            conversationBody.scrollTop = conversationBody.scrollHeight;

            input.value = "";
            sessionUserMessages++;
            maybeEnableFeedback();

            simulateAiResponse(message);
        }

        function setupChatInputEvents() {
            const input = document.getElementById("chatInput");
            if (!input) return;

            const autoResize = () => {
                input.style.height = "auto";
                input.style.height = Math.min(input.scrollHeight, 160) + "px";
            };

            input.addEventListener("input", autoResize);
            autoResize();

            input.addEventListener("keydown", (e) => {
                if (e.key === "Enter" && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });
        }

        function showInitialAiMessages() {
            const body = document.getElementById("conversationBody");
            if (!body) return;

            const raw = localStorage.getItem(CHAT_MESSAGES_KEY);
            if (raw && JSON.parse(raw).length > 0) return;

            const messages = [];

            const firstMsg = {
                text: "Automate conversations and delight customers with our intelligent ChatBot solution. Curious to see it in action?",
                ts: Date.now(),
                sender: "ai"
            };

            const secondMsg = {
                text: getTimeBasedGreeting(),
                ts: Date.now() + 600,
                sender: "ai"
            };

            messages.push(firstMsg, secondMsg);
            localStorage.setItem(CHAT_MESSAGES_KEY, JSON.stringify(messages));

            setTimeout(() => renderMessage(firstMsg), 400);
            setTimeout(() => renderMessage(secondMsg), 1200);
        }

        function getTimeBasedGreeting() {
            const hour = new Date().getHours();

            if (hour >= 5 && hour < 12) {
                return "Good morning, Customer! Welcome back to Chatbot. It's nice to see you again. How can I help you today?";
            }
            if (hour >= 12 && hour < 18) {
                return "Good afternoon, Customer! Welcome back to Chatbot. How can I assist you today?";
            }

            return "Good evening, Customer! Welcome back to Chatbot. How can I help you tonight?";
        }

        function rateHeaderFeedback(value) {
            const upBtn = document.querySelector(".thumb-up-header");
            const downBtn = document.querySelector(".thumb-down-header");
            if (!upBtn || !downBtn) return;

            if (value === "up") {
                upBtn.classList.add("active");
                upBtn.style.background = "#dcfce7";
                upBtn.style.color = "#15803d";
                downBtn.classList.remove("active");
                downBtn.style.background = "#f3f4f6";
                downBtn.style.color = "#6b7280";
            } else {
                downBtn.classList.add("active");
                downBtn.style.background = "#fee2e2";
                downBtn.style.color = "#b91c1c";
                upBtn.classList.remove("active");
                upBtn.style.background = "#f3f4f6";
                upBtn.style.color = "#6b7280";
            }
        }

        function showAssistantFeedback() {
            const shell = document.querySelector(".support-pill-shell");
            if (!shell || !shell.classList.contains("ready")) return;
            shell.classList.add("open");
        }

        function toggleSupportFeedback() {
            const shell = document.querySelector(".support-pill-shell");
            if (!shell || !shell.classList.contains("ready")) return;

            const isOpening = !shell.classList.contains("open");
            shell.classList.toggle("open");

            if (isOpening && window.gsap) {
                const pill = shell.querySelector(".support-pill");
                const sub = shell.querySelector(".support-pill-sub");
                const feedback = shell.querySelector(".support-pill-feedback");

                if (pill) {
                    gsap.fromTo(pill,
                        { opacity: 0, y: -20, scale: 0.9 },
                        { opacity: 1, y: 0, scale: 1, duration: 0.35, ease: "power2.out" }
                    );
                }

                if (sub) {
                    gsap.fromTo(sub,
                        { opacity: 0, y: 10, maxHeight: 0 },
                        { opacity: 1, y: 0, maxHeight: 40, duration: 0.35, ease: "power2.out" }
                    );
                }

                if (feedback) {
                    gsap.fromTo(feedback,
                        { opacity: 0, y: 12, maxHeight: 0 },
                        { opacity: 1, y: 0, maxHeight: 52, duration: 0.4, ease: "power2.out", delay: 0.05 }
                    );
                }
            }
        }

        function toggleAssistantText() {
            const assistantSub = document.getElementById("assistantSub");
            if (!assistantSub) return;

            if (assistantSub.style.opacity === "1") {
                gsap.to(assistantSub, {
                    opacity: 0,
                    y: 10,
                    maxHeight: 0,
                    duration: 0.25,
                    ease: "power1.in"
                });
            } else {
                gsap.to(assistantSub, {
                    opacity: 1,
                    y: 0,
                    maxHeight: 40,
                    duration: 0.3,
                    ease: "power2.out"
                });
            }
        }

        function initSupportPill() {
            const shell = document.querySelector(".support-pill-shell");
            if (!shell) return;
            shell.addEventListener("click", () => {
                toggleSupportFeedback();
            });
        }

        function maybeEnableFeedback() {
            const shell = document.querySelector(".support-pill-shell");
            if (!shell) return;
            if (sessionUserMessages >= 2) {
                shell.classList.add("ready");
            }
        }

        function toggleEmojiPicker() {
            const picker = document.getElementById("emojiPicker");
            if (!picker) return;
            picker.style.display = picker.style.display === "flex" ? "none" : "flex";
        }

        function addEmoji(emoji) {
            const input = document.getElementById("chatInput");
            const picker = document.getElementById("emojiPicker");
            if (!input) return;

            const start = input.selectionStart || input.value.length;
            const end = input.selectionEnd || input.value.length;
            const value = input.value;
            input.value = value.slice(0, start) + emoji + value.slice(end);

            const pos = start + emoji.length;
            input.focus();
            input.setSelectionRange(pos, pos);

            if (picker) picker.style.display = "none";
        }

        function openCloseConfirm() {
            const overlay = document.getElementById("closeOverlay");
            if (!overlay) return;
            overlay.style.display = "flex";
        }

        function hideCloseConfirm() {
            const overlay = document.getElementById("closeOverlay");
            if (!overlay) return;
            overlay.style.display = "none";
        }

        function confirmCloseChat() {
            hideCloseConfirm();
            closeFullChat();
        }

        function simulateAiResponse(userMessage) {
            const conversationBody = document.getElementById("conversationBody");

            const typingDiv = document.createElement("div");
            typingDiv.className = "typing";
            typingDiv.style.display = "flex";
            typingDiv.style.gap = "4px";
            typingDiv.style.alignItems = "center";
            typingDiv.style.padding = "8px 12px";
            typingDiv.style.background = "#f3f4f6";
            typingDiv.style.borderRadius = "16px";
            typingDiv.style.width = "fit-content";
            typingDiv.innerHTML = `<span style="width: 6px; height: 6px; background: #9ca3af; border-radius: 50%; display: inline-block; animation: typing 1s infinite ease-in-out;"></span>
                                   <span style="width: 6px; height: 6px; background: #9ca3af; border-radius: 50%; display: inline-block; animation: typing 1s infinite ease-in-out; animation-delay: 0.15s;"></span>
                                   <span style="width: 6px; height: 6px; background: #9ca3af; border-radius: 50%; display: inline-block; animation: typing 1s infinite ease-in-out; animation-delay: 0.3s;"></span>`;
            conversationBody.appendChild(typingDiv);
            conversationBody.scrollTop = conversationBody.scrollHeight;

            setTimeout(() => {
                typingDiv.remove();

                const row = document.createElement("div");
                row.className = "chat-ai-row d-flex align-items-end gap-2 mb-2";

                const avatar = document.createElement("div");
                avatar.className = "chat-ai-avatar";
                avatar.style.width = "32px";
                avatar.style.height = "32px";
                avatar.style.borderRadius = "50%";
                avatar.style.background = "#f0f1f2";
                avatar.style.display = "flex";
                avatar.style.alignItems = "center";
                avatar.style.justifyContent = "center";
                avatar.style.overflow = "hidden";
                
                const img = document.createElement("img");
                img.src = "Vector.png";
                img.alt = "AI";
                img.style.width = "18px";
                img.style.height = "18px";
                avatar.appendChild(img);

                const aiBubble = document.createElement("div");
                aiBubble.className = "chat-bubble ai";
                aiBubble.style.display = "inline-block";
                aiBubble.style.maxWidth = "80%";
                aiBubble.style.padding = "8px 12px";
                aiBubble.style.margin = "0";
                aiBubble.style.background = "#f3f4f6";
                aiBubble.style.color = "#111827";
                aiBubble.style.borderRadius = "16px";
                aiBubble.style.borderBottomLeftRadius = "4px";
                aiBubble.style.fontSize = "13px";
                aiBubble.style.lineHeight = "1.4";
                aiBubble.textContent = `Thanks for your message: "${userMessage}". How can I assist you further?`;

                row.appendChild(avatar);
                row.appendChild(aiBubble);
                conversationBody.appendChild(row);
                conversationBody.scrollTop = conversationBody.scrollHeight;
            }, 1200);
        }

        document.addEventListener("DOMContentLoaded", function () {
            loadMessages();
            initSupportPill();
            setupChatInputEvents();
        });
    </script>
</body>
</html>