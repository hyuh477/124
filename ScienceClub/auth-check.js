/**
 * 認證檢查腳本
 * 在每個需要登入的頁面中引用此腳本
 * 會自動檢查用戶是否已登入，未登入則重定向到登入頁面
 * 包含統一的登出確認彈窗
 */

(function() {
    'use strict';
    
    // 根據頁面類型判斷應該使用的 API 和登入頁面
    const pageConfig = {
        student: {
            api: 'student_api.php?action=check_session',
            loginPage: 'login_student.html',
            bodyClass: 'student-page',
            theme: { primary: '#3b82f6', secondary: '#2563eb', gradient: 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)' }
        },
        teacher: {
            api: 'teacher_api.php?action=check_session',
            loginPage: 'login_teacher.html',
            bodyClass: 'teacher-page',
            theme: { primary: '#10b981', secondary: '#059669', gradient: 'linear-gradient(135deg, #10b981 0%, #059669 100%)' }
        },
        science_club: {
            api: 'api.php?action=check_session',
            loginPage: 'login_science_club.html',
            bodyClass: 'science-club-page',
            theme: { primary: '#8360c3', secondary: '#2ebf91', gradient: 'linear-gradient(135deg, #8360c3 0%, #2ebf91 100%)' }
        },
        admin: {
            api: 'api.php?action=check_session',
            loginPage: 'login_admin.html',
            bodyClass: 'admin-page',
            theme: { primary: '#f59e0b', secondary: '#d97706', gradient: 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)' }
        }
    };
    
    // 根據頁面 body class 或 URL 判斷頁面類型
    function getPageType() {
        const body = document.body;
        const url = window.location.pathname.toLowerCase();
        
        // 優先根據 body class 判斷
        if (body.classList.contains('student-page') || url.includes('student_')) {
            return 'student';
        }
        if (body.classList.contains('teacher-page') || url.includes('teacher_')) {
            return 'teacher';
        }
        if (body.classList.contains('science-club-page') || url.includes('science_club_')) {
            return 'science_club';
        }
        if (body.classList.contains('admin-page') || url.includes('admin_')) {
            return 'admin';
        }
        
        // 默認返回 null，不進行檢查
        return null;
    }
    
    // 檢查登入狀態
    async function checkAuthentication() {
        const pageType = getPageType();
        
        if (!pageType) {
            console.log('Auth check: 非受保護頁面，跳過檢查');
            return;
        }
        
        const config = pageConfig[pageType];
        
        try {
            const response = await fetch(config.api, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Cache-Control': 'no-cache',
                    'Pragma': 'no-cache'
                }
            });
            
            const result = await response.json();
            
            if (!result.success) {
                console.log('Auth check: 未登入，重定向到登入頁面');
                redirectToLogin(config.loginPage);
            } else {
                console.log('Auth check: 已登入', result.data);
            }
        } catch (error) {
            console.error('Auth check: 驗證請求失敗', error);
            redirectToLogin(config.loginPage);
        }
    }
    
    // 重定向到登入頁面
    function redirectToLogin(loginPage) {
        localStorage.removeItem('loginUser');
        sessionStorage.clear();
        window.location.replace(loginPage);
    }
    
    // 創建登出彈窗的 CSS 樣式
    function createLogoutModalStyles() {
        if (document.getElementById('auth-logout-modal-styles')) return;
        
        const styles = document.createElement('style');
        styles.id = 'auth-logout-modal-styles';
        styles.textContent = `
            .auth-logout-modal-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                backdrop-filter: blur(5px);
                display: none;
                align-items: center;
                justify-content: center;
                z-index: 99999;
                animation: authFadeIn 0.3s ease;
            }
            
            .auth-logout-modal-overlay.show {
                display: flex;
            }
            
            @keyframes authFadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
            .auth-logout-modal {
                background: white;
                border-radius: 20px;
                padding: 0;
                width: 420px;
                max-width: 90%;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                animation: authSlideUp 0.3s ease;
                overflow: hidden;
            }
            
            @keyframes authSlideUp {
                from {
                    transform: translateY(30px) scale(0.95);
                    opacity: 0;
                }
                to {
                    transform: translateY(0) scale(1);
                    opacity: 1;
                }
            }
            
            .auth-logout-modal-header {
                padding: 25px 30px;
                display: flex;
                align-items: center;
                gap: 15px;
            }
            
            .auth-logout-modal-icon {
                width: 50px;
                height: 50px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                color: white;
                animation: authPulse 2s infinite;
            }
            
            @keyframes authPulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); }
            }
            
            .auth-logout-modal-title {
                color: white;
                font-size: 20px;
                font-weight: 600;
                margin: 0;
            }
            
            .auth-logout-modal-body {
                padding: 30px;
            }
            
            .auth-logout-modal-message {
                font-size: 16px;
                color: #333;
                line-height: 1.6;
                margin-bottom: 10px;
            }
            
            .auth-logout-modal-user {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 15px;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                border-radius: 12px;
                margin-top: 15px;
            }
            
            .auth-logout-modal-user-icon {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 18px;
            }
            
            .auth-logout-modal-user-info {
                flex: 1;
            }
            
            .auth-logout-modal-user-label {
                font-size: 12px;
                color: #666;
                margin-bottom: 2px;
            }
            
            .auth-logout-modal-user-name {
                font-size: 16px;
                font-weight: 600;
                color: #333;
            }
            
            .auth-logout-modal-footer {
                padding: 20px 30px;
                display: flex;
                gap: 12px;
                background: #f8f9fa;
                border-top: 1px solid #e9ecef;
            }
            
            .auth-logout-modal-btn {
                flex: 1;
                padding: 12px 24px;
                border: none;
                border-radius: 12px;
                font-size: 15px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }
            
            .auth-logout-modal-btn-cancel {
                background: white;
                color: #666;
                border: 2px solid #dee2e6;
            }
            
            .auth-logout-modal-btn-cancel:hover {
                background: #f8f9fa;
                border-color: #adb5bd;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }
            
            .auth-logout-modal-btn-confirm {
                background: linear-gradient(135deg, #ff4757 0%, #ff6348 100%);
                color: white;
                border: 2px solid transparent;
            }
            
            .auth-logout-modal-btn-confirm:hover {
                background: linear-gradient(135deg, #ff6348 0%, #ff7f50 100%);
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(255, 71, 87, 0.4);
            }
            
            .auth-logout-modal-btn svg {
                width: 16px;
                height: 16px;
            }
        `;
        document.head.appendChild(styles);
    }
    
    // 創建登出彈窗 HTML
    function createLogoutModal() {
        if (document.getElementById('authLogoutModal')) return;
        
        const modal = document.createElement('div');
        modal.id = 'authLogoutModal';
        modal.className = 'auth-logout-modal-overlay';
        modal.innerHTML = `
            <div class="auth-logout-modal">
                <div class="auth-logout-modal-header" id="authLogoutModalHeader">
                    <div class="auth-logout-modal-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </div>
                    <h3 class="auth-logout-modal-title">確認登出</h3>
                </div>
                <div class="auth-logout-modal-body">
                    <p class="auth-logout-modal-message">您確定要登出系統嗎？</p>
                    <div class="auth-logout-modal-user">
                        <div class="auth-logout-modal-user-icon" id="authLogoutUserIcon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <div class="auth-logout-modal-user-info">
                            <div class="auth-logout-modal-user-label">當前帳號</div>
                            <div class="auth-logout-modal-user-name" id="authLogoutUserName">載入中...</div>
                        </div>
                    </div>
                </div>
                <div class="auth-logout-modal-footer">
                    <button class="auth-logout-modal-btn auth-logout-modal-btn-cancel" onclick="window.closeAuthLogoutModal()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        取消
                    </button>
                    <button class="auth-logout-modal-btn auth-logout-modal-btn-confirm" onclick="window.confirmAuthLogout()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        確認登出
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        
        // 點擊背景關閉
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                window.closeAuthLogoutModal();
            }
        });
    }
    
    // 儲存當前登出的頁面類型
    let currentLogoutPageType = null;
    
    // 顯示登出彈窗
    window.showAuthLogoutModal = function(pageType) {
        createLogoutModalStyles();
        createLogoutModal();
        
        currentLogoutPageType = pageType;
        const config = pageConfig[pageType] || pageConfig.student;
        
        // 設置主題色
        const header = document.getElementById('authLogoutModalHeader');
        const userIcon = document.getElementById('authLogoutUserIcon');
        if (header) header.style.background = config.theme.gradient;
        if (userIcon) userIcon.style.background = config.theme.gradient;
        
        // 嘗試獲取用戶名稱
        const userNameEl = document.getElementById('authLogoutUserName');
        if (userNameEl) {
            // 嘗試從頁面上的帳號顯示元素獲取
            const accountText = document.getElementById('accountText');
            if (accountText) {
                userNameEl.textContent = accountText.textContent || '使用者';
            } else {
                userNameEl.textContent = '使用者';
            }
        }
        
        // 顯示彈窗
        const modal = document.getElementById('authLogoutModal');
        if (modal) modal.classList.add('show');
    };
    
    // 關閉登出彈窗
    window.closeAuthLogoutModal = function() {
        const modal = document.getElementById('authLogoutModal');
        if (modal) modal.classList.remove('show');
    };
    
    // 確認登出
    window.confirmAuthLogout = async function() {
        const config = pageConfig[currentLogoutPageType] || pageConfig.student;
        
        // 更新用戶名顯示為登出中
        const userNameEl = document.getElementById('authLogoutUserName');
        if (userNameEl) userNameEl.textContent = '登出中...';
        
        // 禁用按鈕
        const confirmBtn = document.querySelector('.auth-logout-modal-btn-confirm');
        const cancelBtn = document.querySelector('.auth-logout-modal-btn-cancel');
        if (confirmBtn) confirmBtn.disabled = true;
        if (cancelBtn) cancelBtn.disabled = true;
        
        let redirectPage = config.loginPage || 'index.html';
        
        try {
            // 調用後端登出 API
            const response = await fetch('api.php?action=logout', {
                method: 'POST',
                credentials: 'same-origin'
            });
            
            if (response.ok) {
                const data = await response.json();
                // 使用 API 返回的 redirect 頁面，如果沒有則使用默認值
                if (data.redirect) {
                    redirectPage = data.redirect;
                }
            }
        } catch (error) {
            console.error('登出請求失敗:', error);
        }
        
        // 清除本地存儲
        localStorage.removeItem('loginUser');
        localStorage.clear();
        sessionStorage.clear();
        
        // 重定向到登入頁面或角色選擇頁面
        window.location.replace(redirectPage + '?t=' + Date.now());
    };
    
    // 統一的登出函數 - 顯示彈窗
    window.performLogout = function(pageType) {
        window.showAuthLogoutModal(pageType || getPageType() || 'student');
    };
    
    // 防止瀏覽器緩存此頁面
    function preventCaching() {
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                console.log('Auth check: 頁面從緩存恢復，重新檢查登入狀態');
                checkAuthentication();
            }
        });
        
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                console.log('Auth check: 頁面變為可見，重新檢查登入狀態');
                checkAuthentication();
            }
        });
    }
    
    // 頁面加載完成後執行檢查
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            checkAuthentication();
            preventCaching();
        });
    } else {
        checkAuthentication();
        preventCaching();
    }
})();
