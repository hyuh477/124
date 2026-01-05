<?php
// 必須在最開始就設置錯誤處理，避免任何輸出
error_reporting(E_ALL);
ini_set('display_errors', 0); // 關閉顯示錯誤，避免輸出HTML
ini_set('log_errors', 1);

// 設置JSON header - 必須在任何輸出之前
if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
}

include("pdo.php");

// 錯誤處理 (已在 pdo.php 設定，這裡不要重複)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// session_start(); // 已在 pdo.php 執行，不要重複

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// 根據 action 執行對應功能
switch ($action) {

    // admin
    case 'get_users':
        getUsers();
        break;

    case 'add_user':
        addUser();
        break;

    case 'update_user':
        updateUser();
        break;

    case 'delete_user':
        deleteUser();
        break;

    case 'get_user_stats':
        getUserStats();
        break;

    case 'get_science_club_groups':
        getScienceClubGroups();
        break;

    // ==========================================
    // 登入/登出系統
    // ==========================================

    case 'login':
        handleLogin();
        break;

    case 'confirm_role':
        confirmRole();
        break;

    case 'logout':
        handleLogout();
        break;

    case 'check_session':
        checkSession();
        break;

    case 'get_user_info':
        getUserInfo();
        break;

    case 'get_pending_roles':
        getPendingRoles();
        break;

    // ==========================================
    // 功能1：行事曆系統
    // ==========================================

    case 'get_calendar_events':
        getCalendarEvents();
        break;

    case 'add_calendar_event':
        addCalendarEvent();
        break;

    case 'update_calendar_event':
        updateCalendarEvent();
        break;

    case 'delete_calendar_event':
        deleteCalendarEvent();
        break;

    // ==========================================
    // 功能2：活動相簿
    // ==========================================

    case 'get_albums':
        getAlbums();
        break;

    case 'add_album':
        addAlbum();
        break;

    case 'get_album_media':
        getAlbumMedia();
        break;

    case 'upload_media':
        uploadMedia();
        break;

    case 'delete_album':
        deleteAlbum();
        break;

    case 'delete_media':
        deleteMedia();
        break;
    case 'update_album':
        updateAlbum();
        break;

    // ==========================================
    // 功能3：公告系統
    // ==========================================

    case 'get_announcements':
        getAnnouncements();
        break;

    case 'add_announcement':
        addAnnouncement();
        break;

    case 'get_announcement_detail':
        getAnnouncementDetail();
        break;

    case 'update_announcement':
        updateAnnouncement();
        break;

    case 'delete_announcement':
        deleteAnnouncement();
        break;

    // ==========================================
    // 功能4：活動發佈
    // ==========================================

    case 'get_activities':
        getActivities();
        break;

    case 'add_activity':
        addActivity();
        break;

    case 'update_activity':
        updateActivity();
        break;

    case 'delete_activity':
        deleteActivity();
        break;

    case 'get_activity_detail':
        getActivityDetail();
        break;

    // ==========================================
    // 功能6：報名管理
    // ==========================================

    case 'register_activity':
        registerActivity();
        break;

    case 'cancel_registration':
        cancelRegistration();
        break;

    case 'get_registrations':
        getRegistrations();
        break;

    case 'export_registrations':
        exportRegistrations();
        break;

    case 'get_my_registrations':
        getMyRegistrations();
        break;

    case 'update_registration':
        updateRegistration();
        break;

    case 'delete_registration':
        deleteRegistration();
        break;

    // ==========================================
    // 功能5：反饋表單
    // ==========================================

    case 'get_feedback_forms':
        getFeedbackForms();
        break;

    case 'add_feedback_form':
        addFeedbackForm();
        break;

    case 'update_feedback_form':
        updateFeedbackForm();
        break;

    case 'submit_feedback':
        submitFeedback();
        break;

    case 'get_feedback_responses':
        getFeedbackResponses();
        break;

    case 'delete_feedback_form':
        deleteFeedbackForm();
        break;

    // ==========================================
    // 功能7：比賽成績
    // ==========================================

    case 'add_competition_result':
        addCompetitionResult();
        break;

    case 'get_competition_results':
        getCompetitionResults();
        break;

    case 'update_competition_result':
        updateCompetitionResult();
        break;

    case 'delete_competition_result':
        deleteCompetitionResult();
        break;

    // ==========================================
    // 功能8：檔案上傳
    // ==========================================

    case 'create_upload_zone':
        createUploadZone();
        break;

    case 'get_upload_zones':
        getUploadZones();
        break;

    case 'upload_file':
        uploadFile();
        break;

    case 'get_uploaded_files':
        getUploadedFiles();
        break;

    // ==========================================
    // 功能9：簽到系統
    // ==========================================

    case 'create_attendance_session':
        createAttendanceSession();
        break;

    case 'get_attendance_sessions':
        getAttendanceSessions();
        break;

    case 'check_in':
        checkIn();
        break;

    case 'get_attendance_records':
        getAttendanceRecords();
        break;

    // ==========================================
    // 功能10：請假系統
    // ==========================================

    case 'submit_leave_request':
        submitLeaveRequest();
        break;

    case 'get_leave_requests':
        getLeaveRequests();
        break;

    case 'review_leave_request':
        reviewLeaveRequest();
        break;

    case 'get_my_leave_requests':
        getMyLeaveRequests();
        break;

    case 'get_my_schedule':
        getMySchedule();
        break;

    // ==========================================
    // 功能11：開會紀錄
    // ==========================================

    case 'get_meeting_records':
        getMeetingRecords();
        break;

    case 'add_meeting_record':
        addMeetingRecord();
        break;

    case 'update_meeting_record':
        updateMeetingRecord();
        break;

    case 'delete_meeting_record':
        deleteMeetingRecord();
        break;

    // ==========================================
    // 功能12：通知系統
    // ==========================================

    case 'get_notifications':
        getNotifications();
        break;
    case 'mark_notification_read':
        markNotificationRead();
        break;
    case 'mark_all_notifications_read':
        markAllNotificationsRead();
        break;
    case 'delete_notification':
        deleteNotification();
        break;

    case 'toggle_upload_zone_status':
        toggleUploadZoneStatus();
        break;

    case 'delete_upload_zone':
        deleteUploadZone();
        break;

    case 'delete_uploaded_file':
        deleteUploadedFile();
        break;

    case 'get_club_history':
        getClubHistory();
        break;

    case 'add_club_term':
        addClubTerm();
        break;

    case 'update_club_term':
        updateClubTerm();
        break;

    case 'delete_club_term':
        deleteClubTerm();
        break;

    // ==========================================
    // 歷屆會史詳細功能（幹部、金流、企劃書）
    // ==========================================


    case 'get_term_officers':
        getTermOfficers();
        break;

    case 'add_term_officer':
        addTermOfficer();
        break;

    case 'delete_term_officer':
        deleteTermOfficer();
        break;

    case 'get_term_finances':
        getTermFinances();
        break;

    case 'add_term_finance':
        addTermFinance();
        break;

    case 'delete_term_finance':
        deleteTermFinance();
        break;

    case 'get_term_proposals':
        getTermProposals();
        break;

    case 'add_term_proposal':
        addTermProposal();
        break;

    case 'delete_term_proposal':
        deleteTermProposal();
        break;

    case 'get_current_term':
        getCurrentTerm();
        break;

    // ==========================================
    // 職務交接功能
    // ==========================================

    case 'get_my_handover_info':
        getMyHandoverInfo();
        break;

    case 'get_handover_candidates':
        getHandoverCandidates();
        break;

    case 'initiate_handover':
        initiateHandover();
        break;

    case 'check_has_position':
        checkHasPosition();
        break;

    default:
        jsonResponse(false, '未知的 API 操作');
}

// ==========================================
// 用戶管理功能
// ==========================================

function getUsers()
{
    global $pdo;

    error_log("getUsers called - Session: " . json_encode($_SESSION));

    // 檢查登入狀態
    if (!isLoggedIn()) {
        error_log("getUsers - Not logged in");
        jsonResponse(false, '請先登入系統', [
            'session_id' => session_id(),
            'session_data' => $_SESSION
        ]);
        return;
    }

    // 檢查權限
    if ($_SESSION['role'] !== 'admin') {
        error_log("getUsers - Insufficient permissions, role: " . $_SESSION['role']);
        jsonResponse(false, '權限不足，需要管理員權限');
        return;
    }

    try {
        // 獲取用戶列表，並通過 user_roles 表獲取角色
        $stmt = $pdo->query("
            SELECT u.id, u.account, u.name, u.email, u.is_active, u.created_at,
                   s.class,
                   s.enrollment_year as student_enrollment_year,
                   scm.enrollment_year as member_enrollment_year,
                   scm.group_id,
                   scg.group_name,
                   GROUP_CONCAT(r.name ORDER BY r.id SEPARATOR ',') as roles
            FROM `user` u
            LEFT JOIN `user_roles` ur ON u.id = ur.user_id
            LEFT JOIN `roles` r ON ur.role_id = r.id
            LEFT JOIN `student` s ON u.id = s.user_id
            LEFT JOIN `science_club_members` scm ON u.id = scm.user_id
            LEFT JOIN `science_club_groups` scg ON scm.group_id = scg.group_id
            GROUP BY u.id, u.account, u.name, u.email, u.is_active, u.created_at, s.class, s.enrollment_year, scm.enrollment_year, scm.group_id, scg.group_name
            ORDER BY u.created_at DESC
        ");

        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 處理角色欄位，將第一個角色作為主要角色
        foreach ($users as &$user) {
            if (!empty($user['roles'])) {
                $roles_array = explode(',', $user['roles']);
                $user['role'] = $roles_array[0]; // 主要角色（第一個）
            } else {
                $user['role'] = null;
            }
            // 合併入學年度（學生或科學會）
            $user['enrollment_year'] = $user['student_enrollment_year'] ?? $user['member_enrollment_year'] ?? null;
            unset($user['student_enrollment_year'], $user['member_enrollment_year']);
        }

        error_log("getUsers - Success, found " . count($users) . " users");
        jsonResponse(true, '取得成功', $users);

    } catch (Exception $e) {
        error_log("getUsers - Error: " . $e->getMessage());
        jsonResponse(false, '取得失敗: ' . $e->getMessage());
    }
}

function addUser()
{
    global $pdo;

    if (!isLoggedIn()) {
        jsonResponse(false, '請先登入');
        return;
    }

    if ($_SESSION['role'] !== 'admin') {
        jsonResponse(false, '權限不足');
        return;
    }

    $account = trim($_POST['account'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $role = trim($_POST['role'] ?? 'student');
    $email = trim($_POST['email'] ?? '');
    $groupId = isset($_POST['group_id']) ? (int) $_POST['group_id'] : null;
    $memberStatus = isset($_POST['member_status']) && in_array($_POST['member_status'], ['0', '1', '2'])
        ? (int) $_POST['member_status'] : 1;
    $enrollmentYear = isset($_POST['enrollment_year']) && is_numeric($_POST['enrollment_year'])
        ? (int) $_POST['enrollment_year'] : null;

    if (empty($account) || empty($password)) {
        jsonResponse(false, '帳號和密碼不能為空');
        return;
    }

    $stmt = $pdo->prepare("SELECT id FROM `user` WHERE `account` = ?");
    $stmt->execute([$account]);

    if ($stmt->fetch()) {
        jsonResponse(false, '此帳號已存在');
        return;
    }

    try {
        // 開始事務
        $pdo->beginTransaction();

        // 插入用戶（不包含 role 欄位）
        $stmt = $pdo->prepare("
            INSERT INTO `user` (`account`, `name`, `password`, `email`, `is_active`)
            VALUES (?, ?, ?, ?, 1)
        ");

        $result = $stmt->execute([$account, $name, $password, $email]);

        if (!$result) {
            $pdo->rollBack();
            jsonResponse(false, '新增失敗');
            return;
        }

        $userId = $pdo->lastInsertId();

        // 在 user_roles 表中插入角色關聯
        $roleStmt = $pdo->prepare("SELECT id FROM `roles` WHERE `name` = ?");
        $roleStmt->execute([$role]);
        $roleData = $roleStmt->fetch();

        if ($roleData) {
            $roleId = $roleData['id'];
            $userRoleStmt = $pdo->prepare("INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (?, ?)");
            $userRoleStmt->execute([$userId, $roleId]);
        } else {
            $pdo->rollBack();
            jsonResponse(false, '無效的角色名稱');
            return;
        }

        // 如果是學生且有班級或入學年度，更新 student 表
        if ($role === 'student' && (!empty($class) || !empty($enrollmentYear))) {
            // 檢查 student 表是否存在該學號的記錄
            $checkStmt = $pdo->prepare("SELECT student_id FROM `student` WHERE `number` = ?");
            $checkStmt->execute([$account]);
            $existingStudent = $checkStmt->fetch();

            if ($existingStudent) {
                // 更新現有記錄
                $updateStmt = $pdo->prepare("UPDATE `student` SET `student_name` = ?, `class` = ?, `user_id` = ?, `enrollment_year` = ? WHERE `number` = ?");
                $updateStmt->execute([$name ?: $account, $class, $userId, $enrollmentYear, $account]);
            } else {
                // 新增記錄
                $insertStmt = $pdo->prepare("INSERT INTO `student` (`number`, `student_name`, `class`, `user_id`, `enrollment_year`) VALUES (?, ?, ?, ?, ?)");
                $insertStmt->execute([$account, $name ?: $account, $class, $userId, $enrollmentYear]);
            }
        }

        // 如果是科學會成員，新增到 science_club_members 表
        if ($role === 'science_club') {
            // 檢查是否已存在
            $checkStmt = $pdo->prepare("SELECT member_id FROM `science_club_members` WHERE `members_number` = ?");
            $checkStmt->execute([$account]);
            $existingMember = $checkStmt->fetch();

            if ($existingMember) {
                $updateStmt = $pdo->prepare("UPDATE `science_club_members` SET `members_name` = ?, `group_id` = ?, `user_id` = ?, `enrollment_year` = ?, `is_current` = ? WHERE `members_number` = ?");
                $updateStmt->execute([$name ?: $account, $groupId, $userId, $enrollmentYear, $memberStatus, $account]);
            } else {
                $insertStmt = $pdo->prepare("INSERT INTO `science_club_members` (`members_number`, `members_name`, `group_id`, `user_id`, `enrollment_year`, `is_current`) VALUES (?, ?, ?, ?, ?, ?)");
                $insertStmt->execute([$account, $name ?: $account, $groupId, $userId, $enrollmentYear, $memberStatus]);
            }
        }

        // 提交事務
        $pdo->commit();

        jsonResponse(true, '新增成功', [
            'id' => $userId,
            'account' => $account,
            'role' => $role,
            'email' => $email
        ]);

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("addUser error: " . $e->getMessage());
        jsonResponse(false, '新增失敗: ' . $e->getMessage());
    }
}

function updateUser()
{
    global $pdo;

    if (!isLoggedIn()) {
        jsonResponse(false, '請先登入');
        return;
    }

    if ($_SESSION['role'] !== 'admin') {
        jsonResponse(false, '權限不足');
        return;
    }

    $id = $_POST['id'] ?? 0;
    $account = trim($_POST['account'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $groupId = isset($_POST['group_id']) ? (int) $_POST['group_id'] : null;
    $enrollmentYear = isset($_POST['enrollment_year']) && is_numeric($_POST['enrollment_year'])
        ? (int) $_POST['enrollment_year'] : null;

    if (empty($account) || empty($role)) {
        jsonResponse(false, '帳號和角色不能為空');
        return;
    }

    $stmt = $pdo->prepare("SELECT id FROM `user` WHERE `account` = ? AND id != ?");
    $stmt->execute([$account, $id]);

    if ($stmt->fetch()) {
        jsonResponse(false, '此帳號已被使用');
        return;
    }

    try {
        // 開始事務
        $pdo->beginTransaction();

        // 更新用戶資料（不包含 role 欄位）
        if (!empty($password)) {
            $stmt = $pdo->prepare("
                UPDATE `user` 
                SET `account` = ?, `name` = ?, `password` = ?, `email` = ?
                WHERE `id` = ?
            ");
            $result = $stmt->execute([$account, $name, $password, $email, $id]);
        } else {
            $stmt = $pdo->prepare("
                UPDATE `user` 
                SET `account` = ?, `name` = ?, `email` = ?
                WHERE `id` = ?
            ");
            $result = $stmt->execute([$account, $name, $email, $id]);
        }

        if (!$result) {
            $pdo->rollBack();
            jsonResponse(false, '更新失敗');
            return;
        }

        // 更新 user_roles 表：先刪除舊的角色關聯，再插入新的
        $deleteStmt = $pdo->prepare("DELETE FROM `user_roles` WHERE `user_id` = ?");
        $deleteStmt->execute([$id]);

        // 獲取新的 role_id 並插入
        $roleStmt = $pdo->prepare("SELECT id FROM `roles` WHERE `name` = ?");
        $roleStmt->execute([$role]);
        $roleData = $roleStmt->fetch();

        if ($roleData) {
            $roleId = $roleData['id'];
            $userRoleStmt = $pdo->prepare("INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (?, ?)");
            $userRoleStmt->execute([$id, $roleId]);
        } else {
            $pdo->rollBack();
            jsonResponse(false, '無效的角色名稱');
            return;
        }

        // 如果是學生且有班級，更新 student 表
        if ($role === 'student') {
            // 檢查 student 表是否存在該學號的記錄
            $checkStmt = $pdo->prepare("SELECT student_id FROM `student` WHERE `number` = ?");
            $checkStmt->execute([$account]);
            $existingStudent = $checkStmt->fetch();

            if ($existingStudent) {
                // 更新現有記錄
                $updateStmt = $pdo->prepare("UPDATE `student` SET `student_name` = ?, `class` = ?, `user_id` = ?, `enrollment_year` = ? WHERE `number` = ?");
                $updateStmt->execute([$name ?: $account, $class, $id, $enrollmentYear, $account]);
            } else if (!empty($class) || !empty($enrollmentYear)) {
                // 新增記錄（當有班級或入學年度時）
                $insertStmt = $pdo->prepare("INSERT INTO `student` (`number`, `student_name`, `class`, `user_id`, `enrollment_year`) VALUES (?, ?, ?, ?, ?)");
                $insertStmt->execute([$account, $name ?: $account, $class, $id, $enrollmentYear]);
            }
        }

        // 如果是科學會成員，更新 science_club_members 表
        if ($role === 'science_club') {
            // 檢查是否已存在
            $checkStmt = $pdo->prepare("SELECT member_id FROM `science_club_members` WHERE `members_number` = ?");
            $checkStmt->execute([$account]);
            $existingMember = $checkStmt->fetch();

            if ($existingMember) {
                $updateStmt = $pdo->prepare("UPDATE `science_club_members` SET `members_name` = ?, `group_id` = ?, `user_id` = ?, `enrollment_year` = ? WHERE `members_number` = ?");
                $updateStmt->execute([$name ?: $account, $groupId, $id, $enrollmentYear, $account]);
            } else {
                $insertStmt = $pdo->prepare("INSERT INTO `science_club_members` (`members_number`, `members_name`, `group_id`, `user_id`, `enrollment_year`) VALUES (?, ?, ?, ?, ?)");
                $insertStmt->execute([$account, $name ?: $account, $groupId, $id, $enrollmentYear]);
            }
        }

        // 提交事務
        $pdo->commit();

        jsonResponse(true, '更新成功');

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("updateUser error: " . $e->getMessage());
        jsonResponse(false, '更新失敗: ' . $e->getMessage());
    }
}

function deleteUser()
{
    global $pdo;

    if (!isLoggedIn()) {
        jsonResponse(false, '請先登入');
        return;
    }

    if ($_SESSION['role'] !== 'admin') {
        jsonResponse(false, '權限不足');
        return;
    }

    $id = $_POST['id'] ?? 0;

    if ($id <= 0) {
        jsonResponse(false, '無效的用戶ID');
        return;
    }

    if ($id == $_SESSION['user_id']) {
        jsonResponse(false, '不能刪除自己的帳號');
        return;
    }

    try {
        // 開始事務
        $pdo->beginTransaction();

        // 先刪除 user_roles 表中的角色關聯
        $deleteRolesStmt = $pdo->prepare("DELETE FROM `user_roles` WHERE `user_id` = ?");
        $deleteRolesStmt->execute([$id]);

        // 然後刪除用戶
        $stmt = $pdo->prepare("DELETE FROM `user` WHERE `id` = ?");
        $result = $stmt->execute([$id]);

        if ($result) {
            $pdo->commit();
            jsonResponse(true, '刪除成功');
        } else {
            $pdo->rollBack();
            jsonResponse(false, '刪除失敗');
        }

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("deleteUser error: " . $e->getMessage());
        jsonResponse(false, '刪除失敗: ' . $e->getMessage());
    }
}

function getUserStats()
{
    global $pdo;

    if (!isLoggedIn()) {
        jsonResponse(false, '請先登入');
        return;
    }

    if ($_SESSION['role'] !== 'admin') {
        jsonResponse(false, '權限不足');
        return;
    }

    try {
        $stmt = $pdo->query("
            SELECT 
                role,
                COUNT(*) as count
            FROM `user`
            WHERE `is_active` = 1
            GROUP BY role
        ");

        $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [
            'admin' => 0,
            'teacher' => 0,
            'student' => 0,
            'science_club' => 0
        ];

        foreach ($stats as $stat) {
            $result[$stat['role']] = (int) $stat['count'];
        }

        jsonResponse(true, '取得成功', $result);

    } catch (Exception $e) {
        jsonResponse(false, '取得失敗: ' . $e->getMessage());
    }
}

function getScienceClubGroups()
{
    global $pdo;

    // 雖然通常這不需要嚴格權限，但檢查登入是好習慣
    if (!isLoggedIn()) {
        jsonResponse(false, '請先登入');
        return;
    }

    try {
        $stmt = $pdo->query("SELECT group_id, group_name FROM science_club_groups");
        $groups = $stmt->fetchAll(PDO::FETCH_ASSOC);
        jsonResponse(true, '取得成功', $groups);
    } catch (Exception $e) {
        jsonResponse(false, '取得失敗: ' . $e->getMessage());
    }
}


// ==========================================
// 登入/登出功能實作
// ==========================================

// function handleLogin() {
//     global $pdo;

//     $account = trim($_POST['account'] ?? '');
//     $password = trim($_POST['password'] ?? '');
//     $role = trim($_POST['role'] ?? '');

//     if (empty($account) || empty($password) || empty($role)) {
//         echo "<script>alert('請輸入完整帳號、密碼與身份'); history.back();</script>";
//         exit;
//     }

//     try {
//         $stmt = $pdo->prepare("
//             SELECT * FROM `user` 
//             WHERE `account` = ? AND `password` = ? AND `role` = ? AND `is_active` = 1
//         ");
//         $stmt->execute([$account, $password, $role]);
//         $user = $stmt->fetch();

//         if ($user) {
//             session_regenerate_id(true);

//             $_SESSION['user_id'] = $user['id'];
//             $_SESSION['account'] = $user['account'];
//             $_SESSION['role'] = $user['role'];
//             $_SESSION['login_time'] = time();

//             $redirect_map = [
//                 'admin' => 'admin_index.html',
//                 'science_club' => 'science_club_activity_calendar.html',
//                 'teacher' => 'teacher_dashboard.html',
//                 'student' => 'student_index.html'
//             ];

//             $redirect = $redirect_map[$role] ?? 'index.html';

//             // 使用 PHP header 重定向 (更佳)
//             header("Location: $redirect");
//             exit;

//         } else {
//             echo "<script>alert('❌ 帳號、密碼或身份錯誤，請重新輸入'); history.back();</script>";
//             exit;
//         }
//     } catch (Exception $e) {
//         error_log("Login error: " . $e->getMessage());
//         echo "<script>alert('❌ 登入發生錯誤，請聯絡管理員'); history.back();</script>";
//         exit;
//     }
// }
function handleLogin()
{
    global $pdo;

    header('Content-Type: application/json; charset=utf-8');

    $account = trim($_POST['account'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    // 🔧 調試：記錄登入嘗試
    error_log("Login attempt - Account: $account, Role: " . ($role ?: 'auto-detect'));

    // 基本驗證：帳號和密碼為必填
    if (empty($account) || empty($password)) {
        echo json_encode([
            'success' => false,
            'message' => '請輸入帳號和密碼'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    try {
        // 先根據帳號和密碼查找用戶
        $stmt = $pdo->prepare("
            SELECT * FROM `user` 
            WHERE `account` = ? AND `password` = ? AND `is_active` = 1
        ");
        $stmt->execute([$account, $password]);
        $user = $stmt->fetch();

        if (!$user) {
            // 檢查帳號是否存在（但不匹配密碼或未啟用）
            $stmt = $pdo->prepare("SELECT * FROM `user` WHERE `account` = ?");
            $stmt->execute([$account]);
            $user_check = $stmt->fetch();

            if (!$user_check) {
                error_log("Login failed - Account not found: $account");
                echo json_encode([
                    'success' => false,
                    'message' => '❌ 帳號不存在'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            } else if ($user_check['is_active'] != 1) {
                error_log("Login failed - Account is not active: $account");
                echo json_encode([
                    'success' => false,
                    'message' => '❌ 帳號已停用'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            } else {
                error_log("Login failed - Password incorrect for account: $account");
                echo json_encode([
                    'success' => false,
                    'message' => '❌ 密碼錯誤'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
        }

        // 用戶存在且密碼正確，現在檢查角色
        // 獲取用戶的所有角色
        $stmt = $pdo->prepare("
            SELECT r.name as role_name, r.id as role_id
            FROM `user_roles` ur
            JOIN `roles` r ON ur.role_id = r.id
            WHERE ur.user_id = ?
            ORDER BY r.id ASC
        ");
        $stmt->execute([$user['id']]);
        $user_roles = $stmt->fetchAll();

        if (empty($user_roles)) {
            error_log("Login failed - User has no roles: $account");
            echo json_encode([
                'success' => false,
                'message' => '❌ 帳號沒有分配角色，請聯絡管理員'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // 如果提供了 role 參數，驗證用戶是否有該角色並直接登入
        if (!empty($role)) {
            $has_role = false;
            foreach ($user_roles as $user_role) {
                if ($user_role['role_name'] === $role) {
                    $has_role = true;
                    $selected_role = $role;
                    break;
                }
            }

            if (!$has_role) {
                error_log("Login failed - User does not have the specified role: $account, role: $role");
                echo json_encode([
                    'success' => false,
                    'message' => '❌ 帳號沒有此身份權限'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // 直接登入
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['account'] = $user['account'];
            $_SESSION['role'] = $selected_role;
            $_SESSION['login_time'] = time();

            error_log("Login success - User: $account, Role: $selected_role, Session ID: " . session_id());

            $redirect_map = [
                'admin' => 'admin_index.html',
                'science_club' => 'science_club_activity_calendar.html',
                'teacher' => 'teacher_dashboard.html',
                'student' => 'student_index.html'
            ];

            $redirect = $redirect_map[$selected_role] ?? 'index.html';

            echo json_encode([
                'success' => true,
                'message' => '登入成功',
                'redirect' => $redirect
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // 如果沒有提供 role，檢查用戶是否有多個角色
        if (count($user_roles) > 1) {
            // 用戶有多個角色，需要選擇
            // 先將用戶資訊存入 session（暫時不設置 role）
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['account'] = $user['account'];
            $_SESSION['login_time'] = time();
            $_SESSION['pending_roles'] = array_column($user_roles, 'role_name'); // 存儲所有角色供選擇

            error_log("Login - User has multiple roles, need selection: $account, roles: " . implode(', ', array_column($user_roles, 'role_name')));

            // 返回需要選擇角色的回應
            echo json_encode([
                'success' => true,
                'message' => '請選擇登入身份',
                'need_role_selection' => true,
                'roles' => array_column($user_roles, 'role_name'),
                'redirect' => 'select_role.html'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        } else {
            // 只有一個角色，直接登入
            $selected_role = $user_roles[0]['role_name'];

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['account'] = $user['account'];
            $_SESSION['role'] = $selected_role;
            $_SESSION['login_time'] = time();

            error_log("Login success - User: $account, Role: $selected_role, Session ID: " . session_id());

            $redirect_map = [
                'admin' => 'admin_index.html',
                'science_club' => 'science_club_activity_calendar.html',
                'teacher' => 'teacher_dashboard.html',
                'student' => 'student_index.html'
            ];

            $redirect = $redirect_map[$selected_role] ?? 'index.html';

            echo json_encode([
                'success' => true,
                'message' => '登入成功',
                'redirect' => $redirect
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => '❌ 登入發生錯誤，請聯絡管理員'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

function confirmRole()
{
    global $pdo;

    header('Content-Type: application/json; charset=utf-8');

    // 檢查是否已經通過初步登入驗證
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['pending_roles'])) {
        echo json_encode([
            'success' => false,
            'message' => '❌ 請先完成登入驗證'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $selected_role = trim($_POST['role'] ?? '');
    $pending_roles = $_SESSION['pending_roles'];

    // 驗證選擇的角色是否在待選角色列表中
    if (empty($selected_role) || !in_array($selected_role, $pending_roles)) {
        echo json_encode([
            'success' => false,
            'message' => '❌ 無效的角色選擇'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    try {
        // 驗證用戶確實擁有該角色
        $stmt = $pdo->prepare("
            SELECT r.name as role_name
            FROM `user_roles` ur
            JOIN `roles` r ON ur.role_id = r.id
            WHERE ur.user_id = ? AND r.name = ?
        ");
        $stmt->execute([$_SESSION['user_id'], $selected_role]);
        $role_check = $stmt->fetch();

        if (!$role_check) {
            echo json_encode([
                'success' => false,
                'message' => '❌ 帳號沒有此身份權限'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // 設置選定的角色並清除待選角色列表
        $_SESSION['role'] = $selected_role;
        unset($_SESSION['pending_roles']);

        error_log("Role confirmed - User: " . $_SESSION['account'] . ", Role: $selected_role");

        $redirect_map = [
            'admin' => 'admin_index.html',
            'science_club' => 'science_club_activity_calendar.html',
            'teacher' => 'teacher_dashboard.html',
            'student' => 'student_index.html'
        ];

        $redirect = $redirect_map[$selected_role] ?? 'index.html';

        echo json_encode([
            'success' => true,
            'message' => '登入成功',
            'redirect' => $redirect
        ], JSON_UNESCAPED_UNICODE);
        exit;

    } catch (Exception $e) {
        error_log("confirmRole error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => '❌ 確認角色時發生錯誤，請聯絡管理員'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

function getPendingRoles()
{
    header('Content-Type: application/json; charset=utf-8');

    // 檢查是否有待選角色
    if (!isset($_SESSION['pending_roles']) || empty($_SESSION['pending_roles'])) {
        echo json_encode([
            'success' => false,
            'message' => '沒有待選角色'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode([
        'success' => true,
        'roles' => $_SESSION['pending_roles']
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function handleLogout()
{
    global $pdo;

    header('Content-Type: application/json; charset=utf-8');

    // 在清除 session 之前，檢查用戶的角色數量
    $redirect = 'index.html'; // 默認跳轉到登入頁

    if (isset($_SESSION['user_id'])) {
        try {
            // 獲取用戶的所有角色
            $stmt = $pdo->prepare("
                SELECT r.name as role_name
                FROM `user_roles` ur
                JOIN `roles` r ON ur.role_id = r.id
                WHERE ur.user_id = ?
            ");
            $stmt->execute([$_SESSION['user_id']]);
            $user_roles = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // 如果用戶有多個角色，登出後跳轉到角色選擇頁面
            if (count($user_roles) > 1) {
                $redirect = 'select_role.html';
            } else {
                // 只有一個角色，跳轉到登入頁
                $redirect = 'index.html';
            }
        } catch (Exception $e) {
            error_log("Logout error - Could not check user roles: " . $e->getMessage());
            // 發生錯誤時，默認跳轉到登入頁
            $redirect = 'index.html';
        }
    }

    // 清除 session 數據
    $_SESSION = array();

    // 刪除 session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // 銷毀 session
    session_destroy();

    // 返回 JSON 響應，包含跳轉頁面
    echo json_encode([
        'success' => true,
        'message' => '已成功登出',
        'redirect' => $redirect
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function checkSession()
{
    error_log("Checking session - " . json_encode($_SESSION));

    if (isLoggedIn()) {
        jsonResponse(true, '已登入', [
            'account' => $_SESSION['account'],
            'role' => $_SESSION['role'],
            'user_id' => $_SESSION['user_id']
        ]);
    } else {
        jsonResponse(false, '未登入');
    }
}

function getUserInfo()
{
    global $pdo;

    try {
        $userId = $_SESSION['user_id'] ?? 0;
        if (!$userId) {
            jsonResponse(false, '未登入');
            return;
        }

        // ✅ 注意：表名是 user 不是 users
        // 從 user_roles 和 roles 表獲取用戶角色
        $stmt = $pdo->prepare("
            SELECT u.id, u.account, u.name, u.email, scg.group_name, scm.is_current,
                   GROUP_CONCAT(r.name ORDER BY r.id SEPARATOR ',') as roles
            FROM user u
            LEFT JOIN user_roles ur ON u.id = ur.user_id
            LEFT JOIN roles r ON ur.role_id = r.id
            LEFT JOIN science_club_members scm ON u.id = scm.user_id AND r.name = 'science_club'
            LEFT JOIN science_club_groups scg ON scm.group_id = scg.group_id
            WHERE u.id = ?
            GROUP BY u.id, u.account, u.name, u.email, scg.group_name, scm.is_current

        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            jsonResponse(false, '找不到使用者');
            return;
        }

        // 處理角色欄位，獲取主要角色（第一個）
        if (!empty($user['roles'])) {
            $roles_array = explode(',', $user['roles']);
            $user['role'] = $roles_array[0]; // 主要角色
        } else {
            $user['role'] = null;
        }

        // 處理角色顯示名稱
        $role_map = [
            'admin' => '管理員',
            'teacher' => '老師',
            'student' => '學生',
            'science_club' => '科學會'
        ];

        $user['role_name'] = $role_map[$user['role']] ?? $user['role'];

        // 如果是科學會成員且有組別，顯示組別名稱
        if ($user['role'] === 'science_club' && !empty($user['group_name'])) {
            $user['role_name'] = $user['group_name'];
        }

        jsonResponse(true, '獲取成功', $user);
    } catch (Exception $e) {
        error_log("getUserInfo error: " . $e->getMessage());
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

// ==========================================
// 功能1：行事曆系統
// ==========================================

function getCalendarEvents()
{
    global $pdo;

    $role = $_SESSION['role'] ?? 'student';

    if ($role === 'student') {
        $stmt = $pdo->query("
            SELECT * FROM `calendar_events` 
            WHERE `is_public` = 1 
            ORDER BY `event_date` ASC
        ");
    } else {
        $stmt = $pdo->query("
            SELECT * FROM `calendar_events` 
            ORDER BY `event_date` ASC
        ");
    }

    $events = $stmt->fetchAll();
    jsonResponse(true, '取得成功', $events);
}

function addCalendarEvent()
{
    global $pdo;

    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $event_type = $_POST['event_type'] ?? 'activity';
    $color = $_POST['color'] ?? 'blue';
    $location = $_POST['location'] ?? '';
    $is_public = $_POST['is_public'] ?? 1;

    $stmt = $pdo->prepare("
        INSERT INTO `calendar_events` 
        (`title`, `description`, `event_date`, `start_time`, `end_time`, `event_type`, `color`, `location`, `is_public`, `created_by_account`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $created_by = $_SESSION['account'] ?? 'system';
    $result = $stmt->execute([$title, $description, $event_date, $start_time, $end_time, $event_type, $color, $location, $is_public, $created_by]);

    jsonResponse($result, $result ? '新增成功' : '新增失敗');
}

function updateCalendarEvent()
{
    global $pdo;

    $event_id = $_POST['event_id'] ?? 0;
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $event_type = $_POST['event_type'] ?? 'activity';
    $color = $_POST['color'] ?? 'red';
    $is_public = $_POST['is_public'] ?? 0;
    $location = $_POST['location'] ?? '';

    $stmt = $pdo->prepare("
        UPDATE `calendar_events` SET
        `title` = ?, `description` = ?, `event_date` = ?, 
        `start_time` = ?, `end_time` = ?, `event_type` = ?,
        `color` = ?, `is_public` = ?, `location` = ?
        WHERE `event_id` = ?
    ");

    $result = $stmt->execute([
        $title,
        $description,
        $event_date,
        $start_time,
        $end_time,
        $event_type,
        $color,
        $is_public,
        $location,
        $event_id
    ]);

    jsonResponse($result, $result ? '更新成功' : '更新失敗');
}

function deleteCalendarEvent()
{
    global $pdo;

    $event_id = $_POST['event_id'] ?? 0;

    $stmt = $pdo->prepare("DELETE FROM `calendar_events` WHERE `event_id` = ?");
    $result = $stmt->execute([$event_id]);

    jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
}

// ==========================================
// 功能2：活動相簿
// ==========================================

function getAlbums()
{
    global $pdo;

    $role = $_SESSION['role'] ?? 'student';

    if ($role === 'student') {
        $stmt = $pdo->query("SELECT * FROM `photo_albums` WHERE `is_public` = 1 ORDER BY `created_at` DESC");
    } else {
        $stmt = $pdo->query("SELECT * FROM `photo_albums` ORDER BY `created_at` DESC");
    }

    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function addAlbum()
{
    global $pdo;

    $album_name = $_POST['album_name'] ?? '';
    $activity_name = $_POST['activity_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $is_public = $_POST['is_public'] ?? 1;

    $stmt = $pdo->prepare("
        INSERT INTO `photo_albums` 
        (`album_name`, `activity_name`, `description`, `is_public`, `created_by`)
        VALUES (?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([$album_name, $activity_name, $description, $is_public, $_SESSION['account']]);

    if ($result) {
        jsonResponse(true, '新增成功', ['album_id' => $pdo->lastInsertId()]);
    } else {
        jsonResponse(false, '新增失敗');
    }
}

function getAlbumMedia()
{
    global $pdo;

    $album_id = $_GET['album_id'] ?? 0;

    $stmt = $pdo->prepare("
        SELECT * FROM `album_media` 
        WHERE `album_id` = ? 
        ORDER BY `upload_order` ASC, `uploaded_at` DESC
    ");
    $stmt->execute([$album_id]);

    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function uploadMedia()
{
    global $pdo;

    $album_id = $_POST['album_id'] ?? 0;
    $description = $_POST['description'] ?? '';

    if (!isset($_FILES['media_file'])) {
        jsonResponse(false, '沒有上傳檔案');
    }

    $file = $_FILES['media_file'];
    $upload_dir = 'uploads/albums/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_images = ['jpg', 'jpeg', 'png', 'gif'];
    $allowed_videos = ['mp4', 'avi', 'mov'];

    if (in_array($file_ext, $allowed_images)) {
        $media_type = 'image';
    } elseif (in_array($file_ext, $allowed_videos)) {
        $media_type = 'video';
    } else {
        jsonResponse(false, '不支援的檔案格式');
    }

    $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
    $file_path = $upload_dir . $new_filename;

    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        $stmt = $pdo->prepare("
            INSERT INTO `album_media` 
            (`album_id`, `media_type`, `file_path`, `file_name`, `description`)
            VALUES (?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([$album_id, $media_type, $file_path, $file['name'], $description]);

        jsonResponse($result, $result ? '上傳成功' : '上傳失敗');
    } else {
        jsonResponse(false, '檔案上傳失敗');
    }
}

function deleteAlbum()
{
    global $pdo;

    $album_id = $_POST['album_id'] ?? 0;

    // 先刪除相簿內的所有媒體檔案
    $stmt = $pdo->prepare("SELECT file_path FROM `album_media` WHERE `album_id` = ?");
    $stmt->execute([$album_id]);
    $files = $stmt->fetchAll();

    foreach ($files as $file) {
        if (file_exists($file['file_path'])) {
            unlink($file['file_path']);
        }
    }

    // 刪除相簿
    $stmt = $pdo->prepare("DELETE FROM `photo_albums` WHERE `album_id` = ?");
    $result = $stmt->execute([$album_id]);

    jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
}

function deleteMedia()
{
    global $pdo;

    $media_id = $_POST['media_id'] ?? 0;

    $stmt = $pdo->prepare("SELECT file_path FROM `album_media` WHERE `media_id` = ?");
    $stmt->execute([$media_id]);
    $media = $stmt->fetch();

    if ($media && file_exists($media['file_path'])) {
        unlink($media['file_path']);
    }

    $stmt = $pdo->prepare("DELETE FROM `album_media` WHERE `media_id` = ?");
    $result = $stmt->execute([$media_id]);

    jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
}

function updateAlbum()
{
    global $pdo;

    $album_id = $_POST['album_id'] ?? 0;
    $album_name = $_POST['album_name'] ?? '';
    $activity_name = $_POST['activity_name'] ?? '';
    $description = $_POST['description'] ?? '';

    if (!$album_id) {
        jsonResponse(false, '缺少相簿 ID');
        return;
    }

    if (!$album_name || !$activity_name) {
        jsonResponse(false, '請填寫相簿名稱和活動名稱');
        return;
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE `photo_albums` 
            SET `album_name` = ?, 
                `activity_name` = ?, 
                `description` = ?
            WHERE `album_id` = ?
        ");

        $result = $stmt->execute([$album_name, $activity_name, $description, $album_id]);

        if ($result) {
            jsonResponse(true, '更新成功');
        } else {
            jsonResponse(false, '更新失敗');
        }
    } catch (PDOException $e) {
        error_log('更新相簿失敗: ' . $e->getMessage());
        jsonResponse(false, '資料庫錯誤: ' . $e->getMessage());
    }
}

// ==========================================
// 功能3：公告系統
// ==========================================

function getAnnouncements()
{
    global $pdo;

    try {
        $limit = (int) ($_GET['limit'] ?? 20);
        $type = $_GET['type'] ?? '';

        $sql = "SELECT * FROM `announcements`";
        $params = [];
        if ($type) {
            $sql .= " WHERE `announcement_type` = ?";
            $params[] = $type;
        }
        $sql .= " ORDER BY `publish_date` DESC LIMIT ?";
        $params[] = $limit;

        if (!empty($params)) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            $stmt = $pdo->query($sql);
        }

        jsonResponse(true, '取得成功', $stmt->fetchAll());
    } catch (Exception $e) {
        error_log("getAnnouncements error: " . $e->getMessage());
        jsonResponse(false, '取得失敗: ' . $e->getMessage());
    }
}

function checkAnnouncementPermission()
{
    global $pdo;

    // 必須是科學會成員
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'science_club') {
        return false;
    }

    // 查詢使用者的組別
    $stmt = $pdo->prepare("
        SELECT scg.group_name
        FROM science_club_members scm
        JOIN science_club_groups scg ON scm.group_id = scg.group_id
        WHERE scm.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $group = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$group) {
        return false;
    }

    // 允許的組別：會長/副會長, 公關組
    $allowed_groups = ['會長/副會長', '公關組'];
    return in_array($group['group_name'], $allowed_groups);
}

function checkActivityPermission()
{
    global $pdo;

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'science_club') {
        return false;
    }

    $stmt = $pdo->prepare("
        SELECT scg.group_name
        FROM science_club_members scm
        JOIN science_club_groups scg ON scm.group_id = scg.group_id
        WHERE scm.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $group = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$group) {
        return false;
    }

    $allowed_groups = ['會長/副會長', '活動組'];
    return in_array($group['group_name'], $allowed_groups);
}

function checkUploadPermission()
{
    global $pdo;

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'science_club') {
        return false;
    }

    $stmt = $pdo->prepare("
        SELECT scg.group_name
        FROM science_club_members scm
        JOIN science_club_groups scg ON scm.group_id = scg.group_id
        WHERE scm.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $group = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$group) {
        return false;
    }

    $allowed_groups = ['會長/副會長'];
    return in_array($group['group_name'], $allowed_groups);
}

function addAnnouncement()
{
    global $pdo;

    if (!checkAnnouncementPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 公關組 發佈公告');
        return;
    }

    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $type = $_POST['announcement_type'] ?? 'general';
    $is_important = $_POST['is_important'] ?? 0;
    $has_detail = $_POST['has_detail'] ?? 0;
    $detail_content = $_POST['detail_content'] ?? '';

    // 處理發布時間
    // 處理發布時間
    $p_date = $_POST['publish_date'] ?? date('Y-m-d');
    $p_time = $_POST['publish_time'] ?? date('H:i:s');
    $publish_date = $p_date . ' ' . $p_time;

    error_log("addAnnouncement Debug: p_date=$p_date, p_time=$p_time, combined=$publish_date");

    // 如果日期無效，使用當前時間（作為備案，前端應已驗證）
    if (strtotime($publish_date) === false) {
        error_log("addAnnouncement Error: Invalid date format, fallback to NOW");
        $publish_date = date('Y-m-d H:i:s');
    }

    $stmt = $pdo->prepare("
        INSERT INTO `announcements` 
        (`title`, `content`, `announcement_type`, `is_important`, `has_detail`, `detail_content`, `created_by`, `publish_date`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([$title, $content, $type, $is_important, $has_detail, $detail_content, $_SESSION['account'], $publish_date]);

    if ($result) {
        $announcement_id = $pdo->lastInsertId();
    }




    jsonResponse($result, $result ? '發佈成功' : '發佈失敗');
}

function getAnnouncementDetail()
{
    global $pdo;

    $id = $_GET['id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM `announcements` WHERE `announcement_id` = ?");
    $stmt->execute([$id]);
    $announcement = $stmt->fetch();

    if ($announcement) {
        jsonResponse(true, '取得成功', $announcement);
    } else {
        jsonResponse(false, '公告不存在');
    }
}

function updateAnnouncement()
{
    global $pdo;

    if (!checkAnnouncementPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 公關組 編輯公告');
        return;
    }

    $id = $_POST['announcement_id'] ?? 0;
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';

    // 處理發布時間
    $p_date = $_POST['publish_date'] ?? '';
    $p_time = $_POST['publish_time'] ?? '';

    $sql = "UPDATE `announcements` SET `title` = ?, `content` = ?";
    $params = [$title, $content];

    // 只有當傳入日期時間時才更新
    if ($p_date && $p_time) {
        $publish_date = $p_date . ' ' . $p_time;
        if (strtotime($publish_date) !== false) {
            $sql .= ", `publish_date` = ?";
            $params[] = $publish_date;
        }
    }

    $sql .= " WHERE `announcement_id` = ?";
    $params[] = $id;

    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute($params);

    jsonResponse($result, $result ? '更新成功' : '更新失敗');
}

function deleteAnnouncement()
{
    global $pdo;

    if (!checkAnnouncementPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 公關組 刪除公告');
        return;
    }

    $id = $_POST['announcement_id'] ?? 0;

    $stmt = $pdo->prepare("DELETE FROM `announcements` WHERE `announcement_id` = ?");
    $result = $stmt->execute([$id]);

    jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
}

// ==========================================
// 功能4：活動發佈
// ==========================================

function getActivities()
{
    global $pdo;

    try {
        $status = $_GET['status'] ?? 'published';

        $stmt = $pdo->prepare("SELECT * FROM `activities` WHERE `status` = ? ORDER BY `start_date` DESC");
        $stmt->execute([$status]);

        jsonResponse(true, '取得成功', $stmt->fetchAll());
    } catch (Exception $e) {
        error_log("getActivities error: " . $e->getMessage());
        jsonResponse(false, '取得失敗: ' . $e->getMessage());
    }
}

function addActivity()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 發佈活動');
        return;
    }

    $activity_name = $_POST['activity_name'] ?? '';
    $activity_type = $_POST['activity_type'] ?? '';
    $description = $_POST['description'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $registration_start = $_POST['registration_start'] ?? '';
    $registration_end = $_POST['registration_end'] ?? '';
    $modify_deadline = $_POST['modify_deadline'] ?? null;
    $max_participants = $_POST['max_participants'] ?? 0;
    $location = $_POST['location'] ?? '';
    $requirements = $_POST['requirements'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    $created_by = $_POST['created_by'] ?? 'system';

    if ($modify_deadline === 'null' || $modify_deadline === '') {
        $modify_deadline = null;
    }

    $stmt = $pdo->prepare("
        INSERT INTO activities (
            activity_name, activity_type, description, start_date, end_date,
            registration_start, registration_end, modify_deadline, 
            max_participants, location, requirements, status, created_by
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $activity_name,
        $activity_type,
        $description,
        $start_date,
        $end_date,
        $registration_start,
        $registration_end,
        $modify_deadline,
        $max_participants,
        $location,
        $requirements,
        $status,
        $created_by
    ]);

    $activity_id = $pdo->lastInsertId();

    // 如果活動狀態為已發布，創建通知給所有學生和科學會管理員
    if ($status === 'published') {
        try {
            // 根據活動類型設定通知標題和類型
            $notification_title = ($activity_type === 'competition') ? '新比賽發布' : '新活動發布';
            $notification_type = 'registration'; // 活動報名通知

            $notification_message = "新的" . ($activity_type === 'competition' ? '比賽' : '活動') . "：{$activity_name}";
            if ($start_date) {
                $notification_message .= "，活動日期：{$start_date}";
            }

            // 創建通知給所有學生
            $notificationStmt = $pdo->prepare("
                INSERT INTO notifications 
                (recipient_type, recipient_account, notification_type, title, message, related_type, related_id)
                VALUES ('student', NULL, ?, ?, ?, 'activity', ?)
            ");

            $notificationStmt->execute([
                $notification_type,
                $notification_title,
                $notification_message,
                $activity_id
            ]);

            // 創建通知給科學會管理員
            $notificationStmt2 = $pdo->prepare("
                INSERT INTO notifications 
                (recipient_type, recipient_account, notification_type, title, message, related_type, related_id)
                VALUES ('science_club', NULL, ?, ?, ?, 'activity', ?)
            ");

            $notificationStmt2->execute([
                $notification_type,
                $notification_title,
                $notification_message,
                $activity_id
            ]);

            error_log("活動發布通知已創建：activity_id={$activity_id}, title={$notification_title} (學生和科學會管理員)");
        } catch (Exception $e) {
            // 通知創建失敗不影響活動發布
            error_log("創建活動通知失敗：" . $e->getMessage());
        }
    }

    echo json_encode([
        'success' => true,
        'message' => '活動發布成功',
        'activity_id' => $activity_id
    ]);
}

function updateActivity()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 編輯活動');
        return;
    }

    $activity_id = $_POST['activity_id'] ?? 0;
    $activity_name = $_POST['activity_name'] ?? '';
    $activity_type = $_POST['activity_type'] ?? 'activity';
    $description = $_POST['description'] ?? '';
    $start_date = $_POST['start_date'] ?? null;
    $end_date = $_POST['end_date'] ?? null;
    $registration_start = $_POST['registration_start'] ?? null;
    $registration_end = $_POST['registration_end'] ?? null;
    $modify_deadline = $_POST['modify_deadline'] ?? null;
    $max_participants = $_POST['max_participants'] ?? null;
    $location = $_POST['location'] ?? '';
    $requirements = $_POST['requirements'] ?? null;
    $status = $_POST['status'] ?? 'published';

    // 處理空值
    $max_participants = ($max_participants === '' || $max_participants === 'null') ? null : $max_participants;
    $modify_deadline = ($modify_deadline === '' || $modify_deadline === 'null') ? null : $modify_deadline;
    $requirements = ($requirements === '' || $requirements === 'null') ? null : $requirements;

    $stmt = $pdo->prepare("
        UPDATE `activities` 
        SET `activity_name` = ?, 
            `activity_type` = ?,
            `description` = ?,
            `start_date` = ?,
            `end_date` = ?,
            `registration_start` = ?,
            `registration_end` = ?,
            `modify_deadline` = ?,
            `max_participants` = ?,
            `location` = ?,
            `requirements` = ?,
            `status` = ?
        WHERE `activity_id` = ?
    ");

    $result = $stmt->execute([
        $activity_name,
        $activity_type,
        $description,
        $start_date,
        $end_date,
        $registration_start,
        $registration_end,
        $modify_deadline,
        $max_participants,
        $location,
        $requirements,
        $status,
        $activity_id
    ]);

    jsonResponse($result, $result ? '更新成功' : '更新失敗');
}

function deleteActivity()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 刪除活動');
        return;
    }

    $activity_id = $_POST['activity_id'] ?? 0;

    $stmt = $pdo->prepare("DELETE FROM `activities` WHERE `activity_id` = ?");
    $result = $stmt->execute([$activity_id]);

    jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
}

function getActivityDetail()
{
    global $pdo;

    $activity_id = $_GET['activity_id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM `activities` WHERE `activity_id` = ?");
    $stmt->execute([$activity_id]);

    jsonResponse(true, '取得成功', $stmt->fetch());
}

// ==========================================
// 功能6：報名管理
// ==========================================

function registerActivity()
{
    global $pdo;

    $activity_id = $_POST['activity_id'] ?? 0;
    $student_number = $_POST['student_number'] ?? '';
    $student_name = $_POST['student_name'] ?? '';
    $student_class = $_POST['student_class'] ?? '';

    // 檢查是否已報名
    $stmt = $pdo->prepare("SELECT * FROM `registrations` WHERE `activity_id` = ? AND `student_number` = ?");
    $stmt->execute([$activity_id, $student_number]);

    if ($stmt->fetch()) {
        jsonResponse(false, '您已經報名過此活動');
    }

    // 檢查人數限制
    $stmt = $pdo->prepare("SELECT * FROM `activities` WHERE `activity_id` = ?");
    $stmt->execute([$activity_id]);
    $activity = $stmt->fetch();

    if ($activity['max_participants'] && $activity['current_participants'] >= $activity['max_participants']) {
        jsonResponse(false, '報名人數已滿');
    }

    // 新增報名
    $stmt = $pdo->prepare("
        INSERT INTO `registrations` 
        (`activity_id`, `student_number`, `student_name`, `student_class`)
        VALUES (?, ?, ?, ?)
    ");

    $result = $stmt->execute([$activity_id, $student_number, $student_name, $student_class]);

    jsonResponse($result, $result ? '報名成功' : '報名失敗');
}

function cancelRegistration()
{
    global $pdo;

    $registration_id = $_POST['registration_id'] ?? 0;

    $stmt = $pdo->prepare("UPDATE `registrations` SET `status` = 'cancelled' WHERE `registration_id` = ?");
    $result = $stmt->execute([$registration_id]);

    jsonResponse($result, $result ? '取消成功' : '取消失敗');
}

function getRegistrations()
{
    global $pdo;

    $activity_id = $_GET['activity_id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM `registrations` WHERE `activity_id` = ? ORDER BY `registration_time` DESC");
    $stmt->execute([$activity_id]);

    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function getMyRegistrations()
{
    global $pdo;

    $student_number = $_SESSION['account'];

    $stmt = $pdo->prepare("
        SELECT r.*, a.activity_name, a.start_date 
        FROM `registrations` r 
        JOIN `activities` a ON r.activity_id = a.activity_id 
        WHERE r.student_number = ? 
        ORDER BY r.registration_time DESC
    ");
    $stmt->execute([$student_number]);

    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function exportRegistrations()
{
    global $pdo;

    $activity_id = $_GET['activity_id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM `registrations` WHERE `activity_id` = ?");
    $stmt->execute([$activity_id]);
    $registrations = $stmt->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=registrations_' . $activity_id . '.csv');

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

    fputcsv($output, ['學號', '姓名', '班級', '報名時間', '狀態']);

    foreach ($registrations as $reg) {
        fputcsv($output, [
            $reg['student_number'],
            $reg['student_name'],
            $reg['student_class'],
            $reg['registration_time'],
            $reg['status']
        ]);
    }

    fclose($output);
    exit;
}

function updateRegistration()
{
    global $pdo;

    $registration_id = $_POST['registration_id'] ?? 0;
    $student_number = $_POST['student_number'] ?? '';
    $student_name = $_POST['student_name'] ?? '';
    $student_class = $_POST['student_class'] ?? '';
    $status = $_POST['status'] ?? 'registered';

    if (!$registration_id) {
        jsonResponse(false, '缺少報名 ID');
        return;
    }

    if (!$student_number || !$student_name || !$student_class) {
        jsonResponse(false, '請填寫所有必填欄位');
        return;
    }

    // 驗證狀態值
    $valid_statuses = ['registered', 'cancelled', 'attended', 'absent'];
    if (!in_array($status, $valid_statuses)) {
        jsonResponse(false, '無效的狀態值');
        return;
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE `registrations` 
            SET `student_number` = ?, 
                `student_name` = ?, 
                `student_class` = ?, 
                `status` = ?,
                `modified_time` = NOW()
            WHERE `registration_id` = ?
        ");

        $result = $stmt->execute([
            $student_number,
            $student_name,
            $student_class,
            $status,
            $registration_id
        ]);

        if ($result) {
            jsonResponse(true, '更新成功');
        } else {
            jsonResponse(false, '更新失敗');
        }
    } catch (PDOException $e) {
        error_log('更新報名失敗: ' . $e->getMessage());
        jsonResponse(false, '資料庫錯誤: ' . $e->getMessage());
    }
}

/**
 * 刪除報名資料
 */
function deleteRegistration()
{
    global $pdo;

    $registration_id = $_POST['registration_id'] ?? 0;

    if (!$registration_id) {
        jsonResponse(false, '缺少報名 ID');
        return;
    }

    try {
        // 檢查報名是否存在
        $stmt = $pdo->prepare("SELECT * FROM `registrations` WHERE `registration_id` = ?");
        $stmt->execute([$registration_id]);
        $registration = $stmt->fetch();

        if (!$registration) {
            jsonResponse(false, '報名資料不存在');
            return;
        }

        // 刪除報名
        $stmt = $pdo->prepare("DELETE FROM `registrations` WHERE `registration_id` = ?");
        $result = $stmt->execute([$registration_id]);

        if ($result) {
            jsonResponse(true, '刪除成功');
        } else {
            jsonResponse(false, '刪除失敗');
        }
    } catch (PDOException $e) {
        error_log('刪除報名失敗: ' . $e->getMessage());
        jsonResponse(false, '資料庫錯誤: ' . $e->getMessage());
    }
}

// ==========================================
// 功能5：反饋表單
// ==========================================

function getFeedbackForms()
{
    global $pdo;

    $stmt = $pdo->query("SELECT * FROM `feedback_forms` WHERE `is_active` = 1 ORDER BY `created_at` DESC");
    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function addFeedbackForm()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 新增反饋表單');
        return;
    }

    try {
        $form_name = $_POST['form_name'] ?? '';
        $description = $_POST['description'] ?? '';
        $deadline = $_POST['deadline'] ?? null;
        $questions = $_POST['questions'] ?? '[]'; // JSON 格式的題目
        $is_active = $_POST['is_active'] ?? 1;

        if (empty($form_name)) {
            jsonResponse(false, '表單名稱不能為空');
            return;
        }

        // 處理空字串轉 null
        if ($deadline === '' || $deadline === 'null') {
            $deadline = null;
        }

        $stmt = $pdo->prepare("
            INSERT INTO `feedback_forms` 
            (`form_name`, `description`, `deadline`, `questions`, `is_active`, `created_by`)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([$form_name, $description, $deadline, $questions, $is_active, $_SESSION['account'] ?? 'system']);

        $new_form_id = $pdo->lastInsertId();

        if ($result && $is_active == 1) {
            // 發送通知給所有學生
            try {
                $pdo->prepare("
                    INSERT INTO `notifications` 
                    (`recipient_type`, `recipient_account`, `notification_type`, `title`, `message`, `related_type`, `related_id`, `created_at`)
                    VALUES 
                    ('student', NULL, 'feedback_form', '新反饋表單', ?, 'feedback_form', ?, NOW())
                ")->execute(["新的活動反饋表單「{$form_name}」已發佈，請前往填寫。", $new_form_id]);
            } catch (Exception $e) {
                // 通知發送失敗不影響表單建立，僅記錄錯誤
                error_log("Notification error: " . $e->getMessage());
            }
        }

        jsonResponse($result, $result ? '新增成功' : '新增失敗');
    } catch (Exception $e) {
        error_log("addFeedbackForm error: " . $e->getMessage());
        jsonResponse(false, '新增失敗: ' . $e->getMessage());
    }
}

// 更新反饋表單
function updateFeedbackForm()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 更新反饋表單');
        return;
    }

    try {
        $form_id = $_POST['form_id'] ?? 0;
        $form_name = $_POST['form_name'] ?? '';
        $description = $_POST['description'] ?? '';
        $deadline = $_POST['deadline'] ?? null;
        $questions = $_POST['questions'] ?? '[]'; // JSON 格式的題目
        $is_active = $_POST['is_active'] ?? 1;

        if (empty($form_id)) {
            jsonResponse(false, '表單 ID 不能為空');
            return;
        }

        if (empty($form_name)) {
            jsonResponse(false, '表單名稱不能為空');
            return;
        }

        // 處理空字串轉 null
        if ($deadline === '' || $deadline === 'null') {
            $deadline = null;
        }

        $stmt = $pdo->prepare("
            UPDATE `feedback_forms` 
            SET `form_name` = ?, `description` = ?, `deadline` = ?, 
                `questions` = ?, `is_active` = ?
            WHERE `form_id` = ?
        ");

        $result = $stmt->execute([$form_name, $description, $deadline, $questions, $is_active, $form_id]);

        jsonResponse($result, $result ? '更新成功' : '更新失敗');
    } catch (Exception $e) {
        error_log("updateFeedbackForm error: " . $e->getMessage());
        jsonResponse(false, '更新失敗: ' . $e->getMessage());
    }
}

function submitFeedback()
{
    global $pdo;

    $form_id = $_POST['form_id'] ?? 0;
    $student_number = $_POST['student_number'] ?? '';
    $student_name = $_POST['student_name'] ?? '';
    $student_class = $_POST['student_class'] ?? '';
    $satisfaction_score = $_POST['satisfaction_score'] ?? 0;
    $feedback_text = $_POST['feedback_text'] ?? '';

    $stmt = $pdo->prepare("
        INSERT INTO `feedback_responses` 
        (`form_id`, `student_number`, `student_name`, `student_class`, `satisfaction_score`, `feedback_text`)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([$form_id, $student_number, $student_name, $student_class, $satisfaction_score, $feedback_text]);

    jsonResponse($result, $result ? '提交成功' : '提交失敗');
}

function getFeedbackResponses()
{
    global $pdo;

    $form_id = $_GET['form_id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM `feedback_responses` WHERE `form_id` = ? ORDER BY `submitted_at` DESC");
    $stmt->execute([$form_id]);

    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function deleteFeedbackForm()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 刪除反饋表單');
        return;
    }

    $form_id = $_POST['form_id'] ?? 0;

    if (!$form_id) {
        jsonResponse(false, '缺少表單 ID');
        return;
    }

    try {
        // 檢查表單是否存在
        $stmt = $pdo->prepare("SELECT * FROM `feedback_forms` WHERE `form_id` = ?");
        $stmt->execute([$form_id]);
        $form = $stmt->fetch();

        if (!$form) {
            jsonResponse(false, '表單不存在');
            return;
        }

        // 可選：先檢查是否有回應記錄
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM `feedback_responses` WHERE `form_id` = ?");
        $stmt->execute([$form_id]);
        $result = $stmt->fetch();

        if ($result['count'] > 0) {
            // 如果有回應記錄，可以選擇：
            // 1. 阻止刪除
            // jsonResponse(false, '此表單已有 ' . $result['count'] . ' 筆回應，無法刪除');
            // return;

            // 2. 或者一併刪除回應（下面的代碼）
            $stmt = $pdo->prepare("DELETE FROM `feedback_responses` WHERE `form_id` = ?");
            $stmt->execute([$form_id]);
        }

        // 刪除表單
        $stmt = $pdo->prepare("DELETE FROM `feedback_forms` WHERE `form_id` = ?");
        $result = $stmt->execute([$form_id]);

        if ($result) {
            jsonResponse(true, '刪除成功');
        } else {
            jsonResponse(false, '刪除失敗');
        }
    } catch (PDOException $e) {
        error_log('刪除表單失敗: ' . $e->getMessage());
        jsonResponse(false, '資料庫錯誤: ' . $e->getMessage());
    }
}

// ==========================================
// 功能7：比賽成績
// ==========================================

function addCompetitionResult()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 管理比賽成績');
        return;
    }

    $activity_id = $_POST['activity_id'] ?? 0;
    $student_number = $_POST['student_number'] ?? '';
    $student_name = $_POST['student_name'] ?? '';
    $student_class = $_POST['student_class'] ?? '';
    $score = $_POST['score'] ?? null;
    $rank = $_POST['rank'] ?? null;
    $award = $_POST['award'] ?? '';

    $stmt = $pdo->prepare("
        INSERT INTO `competition_results` 
        (`activity_id`, `student_number`, `student_name`, `student_class`, `score`, `rank`, `award`)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([$activity_id, $student_number, $student_name, $student_class, $score, $rank, $award]);

    jsonResponse($result, $result ? '新增成功' : '新增失敗');
}

function getCompetitionResults()
{
    global $pdo;

    $activity_id = $_GET['activity_id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM `competition_results` WHERE `activity_id` = ? ORDER BY `rank` ASC");
    $stmt->execute([$activity_id]);

    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function updateCompetitionResult()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 管理比賽成績');
        return;
    }

    $result_id = $_POST['result_id'] ?? 0;
    $score = $_POST['score'] ?? null;
    $rank = $_POST['rank'] ?? null;
    $award = $_POST['award'] ?? '';

    $stmt = $pdo->prepare("UPDATE `competition_results` SET `score` = ?, `rank` = ?, `award` = ? WHERE `result_id` = ?");
    $result = $stmt->execute([$score, $rank, $award, $result_id]);

    jsonResponse($result, $result ? '更新成功' : '更新失敗');
}

function deleteCompetitionResult()
{
    global $pdo;

    if (!checkActivityPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 或 活動組 管理比賽成績');
        return;
    }

    $result_id = $_POST['result_id'] ?? 0;

    $stmt = $pdo->prepare("DELETE FROM `competition_results` WHERE `result_id` = ?");
    $result = $stmt->execute([$result_id]);

    jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
}

// ==========================================
// 功能8：檔案上傳
// ==========================================

function createUploadZone()
{
    global $pdo;

    if (!checkUploadPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 開放上傳檔案');
        return;
    }

    $zone_name = $_POST['zone_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $activity_id = $_POST['activity_id'] ?? null;
    $file_types = $_POST['file_types'] ?? '';
    $max_file_size = $_POST['max_file_size'] ?? 10;
    $deadline = $_POST['deadline'] ?? null;

    $stmt = $pdo->prepare("
        INSERT INTO `file_upload_zones` 
        (`zone_name`, `description`, `activity_id`, `file_types`, `max_file_size`, `deadline`, `created_by`)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([$zone_name, $description, $activity_id, $file_types, $max_file_size, $deadline, $_SESSION['account']]);

    jsonResponse($result, $result ? '新增成功' : '新增失敗');
}

function getUploadZones()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM file_upload_zones ORDER BY created_at DESC");
    jsonResponse(true, "取得成功", $stmt->fetchAll());
}

function addUploadZone()
{
    global $pdo;
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    $max_file_size = $_POST['max_file_size'] ?? 10;
    $max_files = $_POST['max_files'] ?? 3;
    $allowed_types = $_POST['allowed_types'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO upload_zones (name, description, deadline, max_file_size, max_files, allowed_types) VALUES (?, ?, ?, ?, ?, ?)");
    $ok = $stmt->execute([$name, $description, $deadline, $max_file_size, $max_files, $allowed_types]);

    jsonResponse($ok, $ok ? "建立成功" : "建立失敗");
}

function deleteUploadZone()
{
    global $pdo;

    if (!checkUploadPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 刪除上傳區');
        return;
    }
    $zone_id = $_POST['zone_id'] ?? 0;

    // 先刪除相關的檔案
    $stmt = $pdo->prepare("DELETE FROM `student_uploads` WHERE `zone_id` = ?");
    $stmt->execute([$zone_id]);

    // 再刪除上傳區
    $stmt = $pdo->prepare("DELETE FROM `file_upload_zones` WHERE `zone_id` = ?");
    $result = $stmt->execute([$zone_id]);

    jsonResponse($result, $result ? "刪除成功" : "刪除失敗");
}

function uploadFile()
{
    global $pdo;

    $zone_id = $_POST['zone_id'] ?? 0;
    $student_number = $_POST['student_number'] ?? '';
    $student_name = $_POST['student_name'] ?? '';
    $title = $_POST['title'] ?? '';
    $upload_type = $_POST['upload_type'] ?? '其他';

    if (!isset($_FILES['file'])) {
        jsonResponse(false, '沒有上傳檔案');
    }

    $file = $_FILES['file'];
    $upload_dir = 'uploads/files/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
    $file_path = $upload_dir . $new_filename;

    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        $stmt = $pdo->prepare("
            INSERT INTO `student_uploads` 
            (`zone_id`, `student_number`, `student_name`, `title`, `image`, `upload_type`, `file_size`)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([$zone_id, $student_number, $student_name, $title, $file_path, $upload_type, $file['size']]);

        jsonResponse($result, $result ? '上傳成功' : '上傳失敗');
    } else {
        jsonResponse(false, '檔案上傳失敗');
    }
}

function getUploadedFiles()
{
    global $pdo;
    $zone_id = $_GET['zone_id'] ?? 0;

    // 查询 student_uploads 表，因为学生上传的文件存储在这里
    $stmt = $pdo->prepare("
    SELECT 
      upload_id,
      zone_id,
      student_number,
      student_name,
      title,
      image as file_path,
      file_extension,
      upload_type,
      file_size,
      uploaded_at
    FROM student_uploads 
    WHERE zone_id = ? 
    ORDER BY uploaded_at DESC
  ");
    $stmt->execute([$zone_id]);
    $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 为了兼容前端代码，将字段名映射
    $result = array_map(function ($file) {
        return [
            'upload_id' => $file['upload_id'],
            'zone_id' => $file['zone_id'],
            'student_number' => $file['student_number'],
            'student_name' => $file['student_name'],
            'title' => $file['title'],
            'image' => $file['file_path'], // 前端使用 image 字段
            'file_path' => $file['file_path'],
            'file_extension' => $file['file_extension'],
            'upload_type' => $file['upload_type'],
            'file_size' => $file['file_size'],
            'uploaded_at' => $file['uploaded_at']
        ];
    }, $files);

    jsonResponse(true, "取得成功", $result);
}

// ==========================================
// 功能9：簽到系統
// ==========================================

function createAttendanceSession()
{
    global $pdo;

    $session_name = $_POST['session_name'] ?? '';
    $session_date = $_POST['session_date'] ?? '';
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $location = $_POST['location'] ?? '';

    $stmt = $pdo->prepare("
        INSERT INTO `attendance_sessions` 
        (`session_name`, `session_date`, `start_time`, `end_time`, `location`, `created_by`)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([$session_name, $session_date, $start_time, $end_time, $location, $_SESSION['account']]);

    jsonResponse($result, $result ? '新增成功' : '新增失敗');
}

function getAttendanceSessions()
{
    global $pdo;

    $stmt = $pdo->query("SELECT * FROM `attendance_sessions` ORDER BY `session_date` DESC");
    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function checkIn()
{
    global $pdo;

    $session_id = $_POST['session_id'] ?? 0;
    $member_name = $_POST['member_name'] ?? '';
    $member_number = $_POST['member_number'] ?? '';

    // 檢查是否已簽到
    $stmt = $pdo->prepare("SELECT * FROM `attendance_records` WHERE `session_id` = ? AND `member_number` = ?");
    $stmt->execute([$session_id, $member_number]);

    if ($stmt->fetch()) {
        jsonResponse(false, '您已經簽到過了');
    }

    $stmt = $pdo->prepare("
        INSERT INTO `attendance_records` 
        (`session_id`, `member_name`, `member_number`)
        VALUES (?, ?, ?)
    ");

    $result = $stmt->execute([$session_id, $member_name, $member_number]);

    jsonResponse($result, $result ? '簽到成功' : '簽到失敗');
}

function getAttendanceRecords()
{
    global $pdo;

    $session_id = $_GET['session_id'] ?? null;
    $date_filter = $_GET['date'] ?? null;
    $department_filter = $_GET['department'] ?? null;

    // 構建 SQL 查詢
    $sql = "SELECT ar.*, s.session_name, s.session_date 
            FROM `attendance_records` ar 
            LEFT JOIN `attendance_sessions` s ON ar.session_id = s.session_id 
            WHERE 1=1";
    $params = [];

    // 如果有 session_id，按 session_id 篩選
    if ($session_id) {
        $sql .= " AND ar.session_id = ?";
        $params[] = $session_id;
    }

    // 如果有日期篩選，按日期篩選
    if ($date_filter) {
        $sql .= " AND DATE(ar.check_in_time) = ?";
        $params[] = $date_filter;
    }

    // 如果有部門篩選，按部門篩選
    if ($department_filter) {
        $sql .= " AND ar.department = ?";
        $params[] = $department_filter;
    }

    $sql .= " ORDER BY ar.check_in_time DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    jsonResponse(true, '取得成功', $stmt->fetchAll(PDO::FETCH_ASSOC));
}


// ==========================================
// 功能10：請假系統
// ==========================================

function submitLeaveRequest()
{
    global $pdo;

    $applicant_name = $_POST['applicant_name'] ?? '';
    $applicant_number = $_POST['applicant_number'] ?? '';
    $leave_type = $_POST['leave_type'] ?? 'personal';
    $leave_date = $_POST['leave_date'] ?? '';
    $end_date = $_POST['end_date'] ?? null;
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $reason = $_POST['reason'] ?? '';

    try {
        $pdo->beginTransaction();

        // 插入请假申请
        $stmt = $pdo->prepare("
            INSERT INTO `leave_requests` 
            (`applicant_name`, `applicant_number`, `leave_type`, `leave_date`, `end_date`, `start_time`, `end_time`, `reason`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([$applicant_name, $applicant_number, $leave_type, $leave_date, $end_date, $start_time, $end_time, $reason]);

        if (!$result) {
            $pdo->rollBack();
            jsonResponse(false, '提交失敗');
            return;
        }

        // 获取刚插入的请假申请ID
        $request_id = $pdo->lastInsertId();

        // 创建通知给所有老师
        try {
            // 格式化请假日期显示
            $leave_date_display = $leave_date;
            if ($end_date && $end_date != $leave_date) {
                $leave_date_display .= " 至 " . $end_date;
            }
            if ($start_time) {
                $leave_date_display .= " " . substr($start_time, 0, 5); // 只取時分
                if ($end_time) {
                    $leave_date_display .= " - " . substr($end_time, 0, 5);
                }
            }

            // 获取假别名称
            $leave_type_names = [
                'sick' => '病假',
                'personal' => '事假',
                'official' => '公假',
                'other' => '其他'
            ];
            $leave_type_name = $leave_type_names[$leave_type] ?? $leave_type;

            $notification_title = '新的請假申請';
            $notification_message = "{$applicant_name} 提交了{$leave_type_name}申請，請假日期：{$leave_date_display}";

            // 尝试使用 leave_request 类型，如果失败则使用 approval
            $notification_type = 'approval'; // 使用现有类型

            // 创建通知给所有老师
            // 注意：related_type 设置为 'leave_request' 以便 teacher_api.php 识别
            $notificationStmt = $pdo->prepare("
                INSERT INTO notifications 
                (recipient_type, recipient_account, notification_type, title, message, related_type, related_id)
                VALUES ('teacher', NULL, ?, ?, ?, 'leave_request', ?)
            ");

            $notificationStmt->execute([
                $notification_type,
                $notification_title,
                $notification_message,
                $request_id
            ]);

            error_log("請假申請通知已創建：request_id={$request_id}, title={$notification_title}");
        } catch (Exception $e) {
            // 通知創建失敗不影響請假申請提交
            error_log("創建請假通知失敗：" . $e->getMessage());
        }

        $pdo->commit();
        jsonResponse(true, '提交成功');

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("提交請假申請失敗：" . $e->getMessage());
        jsonResponse(false, '提交失敗: ' . $e->getMessage());
    }
}

function getLeaveRequests()
{
    global $pdo;

    $status = $_GET['status'] ?? 'all';

    if ($status === 'all') {
        $stmt = $pdo->query("SELECT * FROM `leave_requests` ORDER BY `submitted_at` DESC");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM `leave_requests` WHERE `status` = ? ORDER BY `submitted_at` DESC");
        $stmt->execute([$status]);
    }

    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function reviewLeaveRequest()
{
    global $pdo;

    $request_id = $_POST['request_id'] ?? 0;
    $status = $_POST['status'] ?? 'approved';
    $review_comment = $_POST['review_comment'] ?? '';

    $stmt = $pdo->prepare("
        UPDATE `leave_requests` 
        SET `status` = ?, `review_comment` = ?, `reviewed_by` = ?, `reviewed_at` = NOW() 
        WHERE `request_id` = ?
    ");

    $result = $stmt->execute([$status, $review_comment, $_SESSION['account'], $request_id]);

    jsonResponse($result, $result ? '審核成功' : '審核失敗');
}

function getMyLeaveRequests()
{
    global $pdo;

    $applicant_number = $_SESSION['account'] ?? '';

    if (!$applicant_number) {
        jsonResponse(false, '請先登入');
    }

    $stmt = $pdo->prepare("
        SELECT * FROM `leave_requests` 
        WHERE `applicant_number` = ? 
        ORDER BY `submitted_at` DESC
    ");
    $stmt->execute([$applicant_number]);

    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

/**
 * 獲取班表（供科學社查看）
 * 讀取老師在 teacher_schedules_classes.html 建立的班表
 */
function getMySchedule()
{
    global $pdo;

    $week = $_GET['week'] ?? '';

    // 計算週開始日期
    $today = new DateTime();
    $dayOfWeek = $today->format('N'); // 1 = 星期一, 7 = 星期日
    $today->modify('-' . ($dayOfWeek - 1) . ' days'); // 回到本週一

    if ($week === 'next') {
        $today->modify('+7 days'); // 下週一
    }

    $weekStart = $today->format('Y-m-d');

    try {
        // 從 work_schedules 表讀取班表資料
        $stmt = $pdo->prepare("
            SELECT 
                schedule_id,
                week_start_date,
                day_of_week,
                time_slot,
                staff_name,
                notes
            FROM work_schedules
            WHERE week_start_date = ?
            ORDER BY 
                FIELD(day_of_week, '星期一', '星期二', '星期三', '星期四', '星期五', '星期六', '星期日'),
                time_slot
        ");
        $stmt->execute([$weekStart]);
        $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 組織資料成前端需要的格式
        $weekDays = ['星期一', '星期二', '星期三', '星期四', '星期五', '星期六', '星期日'];
        $result = [];

        foreach ($weekDays as $index => $dayName) {
            $date = clone $today;
            $date->modify('+' . $index . ' days');

            $dayData = [
                'date' => $date->format('Y-m-d'),
                'dayName' => $dayName,
                'shifts' => []
            ];

            // 找出該天的所有班次
            foreach ($schedules as $schedule) {
                if ($schedule['day_of_week'] === $dayName && !empty($schedule['staff_name'])) {
                    // 判斷時段類型
                    $period = 'morning';
                    $timeSlot = $schedule['time_slot'];
                    if (
                        strpos($timeSlot, '12:') !== false || strpos($timeSlot, '13:') !== false ||
                        strpos($timeSlot, '14:') !== false || strpos($timeSlot, '15:') !== false ||
                        strpos($timeSlot, '16:') !== false || strpos($timeSlot, '17:') !== false
                    ) {
                        $period = 'afternoon';
                    } elseif (
                        strpos($timeSlot, '18:') !== false || strpos($timeSlot, '19:') !== false ||
                        strpos($timeSlot, '20:') !== false || strpos($timeSlot, '21:') !== false
                    ) {
                        $period = 'evening';
                    }

                    $dayData['shifts'][] = [
                        'time' => $timeSlot,
                        'position' => $schedule['staff_name'],
                        'period' => $period,
                        'notes' => $schedule['notes'] ?? ''
                    ];
                }
            }

            $result[] = $dayData;
        }

        jsonResponse(true, '獲取班表成功', $result);

    } catch (Exception $e) {
        error_log("getMySchedule error: " . $e->getMessage());
        jsonResponse(false, '獲取班表失敗: ' . $e->getMessage());
    }
}

// ==========================================
// 功能11：開會紀錄
// ==========================================

function getMeetingRecords()
{
    global $pdo;

    $stmt = $pdo->query("SELECT * FROM `meeting_records` ORDER BY `meeting_date` DESC");
    jsonResponse(true, '取得成功', $stmt->fetchAll());
}

function addMeetingRecord()
{
    global $pdo;

    $meeting_title = $_POST['meeting_title'] ?? '';
    $meeting_date = $_POST['meeting_date'] ?? '';
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $location = $_POST['location'] ?? '';
    $attendees = $_POST['attendees'] ?? '';
    $agenda = $_POST['agenda'] ?? '';
    $content = $_POST['content'] ?? '';
    $decisions = $_POST['decisions'] ?? '';
    $action_items = $_POST['action_items'] ?? '';
    $next_meeting = $_POST['next_meeting'] ?? null;

    $stmt = $pdo->prepare("
        INSERT INTO `meeting_records` 
        (`meeting_title`, `meeting_date`, `start_time`, `end_time`, `location`, 
         `attendees`, `agenda`, `content`, `decisions`, `action_items`, `next_meeting`, `created_by`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([
        $meeting_title,
        $meeting_date,
        $start_time,
        $end_time,
        $location,
        $attendees,
        $agenda,
        $content,
        $decisions,
        $action_items,
        $next_meeting,
        $_SESSION['account']
    ]);

    jsonResponse($result, $result ? '新增成功' : '新增失敗');
}

function updateMeetingRecord()
{
    global $pdo;

    $meeting_id = $_POST['meeting_id'] ?? 0;
    $meeting_title = $_POST['meeting_title'] ?? '';
    $meeting_date = $_POST['meeting_date'] ?? '';
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $location = $_POST['location'] ?? '';
    $attendees = $_POST['attendees'] ?? '';
    $agenda = $_POST['agenda'] ?? '';
    $content = $_POST['content'] ?? '';
    $decisions = $_POST['decisions'] ?? '';
    $action_items = $_POST['action_items'] ?? '';
    $next_meeting = $_POST['next_meeting'] ?? null;

    // 處理空字串轉 null
    if ($start_time === '' || $start_time === 'null')
        $start_time = null;
    if ($end_time === '' || $end_time === 'null')
        $end_time = null;
    if ($next_meeting === '' || $next_meeting === 'null')
        $next_meeting = null;

    $stmt = $pdo->prepare("
        UPDATE `meeting_records` SET 
            `meeting_title` = ?, 
            `meeting_date` = ?, 
            `start_time` = ?, 
            `end_time` = ?, 
            `location` = ?, 
            `attendees` = ?, 
            `agenda` = ?, 
            `content` = ?, 
            `decisions` = ?, 
            `action_items` = ?, 
            `next_meeting` = ?
        WHERE `meeting_id` = ?
    ");
    $result = $stmt->execute([
        $meeting_title,
        $meeting_date,
        $start_time,
        $end_time,
        $location,
        $attendees,
        $agenda,
        $content,
        $decisions,
        $action_items,
        $next_meeting,
        $meeting_id
    ]);

    jsonResponse($result, $result ? '更新成功' : '更新失敗');
}

function deleteMeetingRecord()
{
    global $pdo;

    $meeting_id = $_POST['meeting_id'] ?? 0;

    $stmt = $pdo->prepare("DELETE FROM `meeting_records` WHERE `meeting_id` = ?");
    $result = $stmt->execute([$meeting_id]);

    jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
}

// ==========================================
// 功能12：通知系統
// ==========================================

function getNotifications()
{
    global $pdo;

    try {
        $sci_account = $_SESSION['account'] ?? 'science_club';
        $limit = (int) ($_GET['limit'] ?? 20);

        // 获取当前用户的账号和可能关联的成员编号
        $account_numbers = [$sci_account];
        try {
            // 查询 science_club_members 表，获取成员编号
            $memberStmt = $pdo->prepare("
                SELECT members_number 
                FROM science_club_members 
                WHERE user_id IN (SELECT id FROM user WHERE account = ?)
            ");
            $memberStmt->execute([$sci_account]);
            $memberNumbers = $memberStmt->fetchAll(PDO::FETCH_COLUMN);
            if (!empty($memberNumbers)) {
                $account_numbers = array_merge($account_numbers, $memberNumbers);
            }

            // 如果账号本身是成员编号，也加入
            $directMemberStmt = $pdo->prepare("
                SELECT members_number 
                FROM science_club_members 
                WHERE members_number = ?
            ");
            $directMemberStmt->execute([$sci_account]);
            if ($directMemberStmt->fetch()) {
                $account_numbers[] = $sci_account;
            }
        } catch (Exception $e) {
            error_log("獲取成員編號失敗：" . $e->getMessage());
        }

        $account_numbers = array_values(array_unique(array_filter($account_numbers)));
        $placeholders = implode(',', array_fill(0, count($account_numbers), '?'));

        $stmt = $pdo->prepare("
            SELECT 
                notification_id,
                recipient_type,
                recipient_account,
                notification_type,
                title,
                message,
                related_type,
                related_id,
                is_read,
                read_at,
                created_at
            FROM notifications
            WHERE (
                (recipient_type = 'science_club' AND (recipient_account IN ({$placeholders}) OR recipient_account IS NULL))
                OR recipient_type = 'all'
            )
            AND is_deleted = 0
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $params = array_merge($account_numbers, [$limit]);
        $stmt->execute($params);
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($notifications as &$notification) {
            $notification['time_ago'] = formatTimeAgo($notification['created_at']);

            // 检查是否是请假相关通知（通过 related_type）
            $is_leave_request = (isset($notification['related_type']) && $notification['related_type'] === 'leave_request');

            if ($is_leave_request) {
                $notification['icon'] = 'clipboard-check';
                $notification['link'] = 'science_club_request_review.html';
                if (strpos($notification['title'], '已核准') !== false || strpos($notification['title'], '已批准') !== false) {
                    $notification['type_label'] = '請假核准';
                } else if (strpos($notification['title'], '已拒絕') !== false || strpos($notification['title'], '已拒绝') !== false) {
                    $notification['type_label'] = '請假拒絕';
                } else {
                    $notification['type_label'] = '請假通知';
                }
            } else {
                switch ($notification['notification_type']) {
                    case 'calendar':
                        $notification['icon'] = 'clipboard-check';
                        $notification['link'] = 'science_club_activity_calendar.html';
                        $notification['type_label'] = '行事曆';
                        break;
                    case 'announcement':
                        $notification['icon'] = 'bullhorn';
                        $notification['link'] = 'science_club_publish_announcement.html';
                        $notification['type_label'] = '發佈公告';
                        break;
                    case 'announceActivities':
                        $notification['icon'] = 'trophy';
                        $notification['link'] = 'science_club_activity_publish.html';
                        $notification['type_label'] = '發佈活動/比賽';
                        break;
                    case 'registration':
                        $notification['icon'] = 'calendar-plus';
                        $notification['link'] = 'science_club_activity_publish.html';
                        $notification['type_label'] = '新活動/比賽';
                        break;
                    case 'anounceForm':
                        $notification['icon'] = 'file-alt';
                        $notification['link'] = 'science_club_table_publish.html';
                        $notification['type_label'] = '發佈表單';
                        break;
                    default:
                        $notification['icon'] = 'bell';
                        $notification['link'] = null;
                        $notification['type_label'] = '系統通知';
                }
            }
        }

        echo json_encode([
            'success' => true,
            'data' => $notifications
        ], JSON_UNESCAPED_UNICODE);
        exit;

    } catch (Exception $e) {
        error_log("getNotifications error: " . $e->getMessage());
        jsonResponse(false, '獲取通知失敗: ' . $e->getMessage());
    }
}

function markNotificationRead()
{
    global $pdo;

    $notification_id = $_POST['notification_id'] ?? 0;
    $sci_account = $_SESSION['account'] ?? 'science_club';

    try {
        $stmt = $pdo->prepare("
            UPDATE notifications 
            SET is_read = 1, read_at = NOW()
            WHERE notification_id = ?
            AND (
                (recipient_type = 'science_club' AND (recipient_account = ? OR recipient_account IS NULL))
                OR recipient_type = 'all'
            )
        ");
        $result = $stmt->execute([$notification_id, $sci_account]);

        jsonResponse($result, $result ? '已標記為已讀' : '操作失敗');

    } catch (Exception $e) {
        jsonResponse(false, '操作失敗: ' . $e->getMessage());
    }
}

function markAllNotificationsRead()
{
    global $pdo;

    $sci_account = $_SESSION['account'] ?? 'science_club';

    try {
        $stmt = $pdo->prepare("
            UPDATE notifications 
            SET is_read = 1, read_at = NOW()
            WHERE (
                (recipient_type = 'science_club' AND (recipient_account = ? OR recipient_account IS NULL))
                OR recipient_type = 'all'
            )
            AND is_read = 0
            AND is_deleted = 0
        ");
        $result = $stmt->execute([$sci_account]);

        jsonResponse($result, $result ? '全部已標記為已讀' : '操作失敗');

    } catch (Exception $e) {
        jsonResponse(false, '操作失敗: ' . $e->getMessage());
    }
}

function deleteNotification()
{
    global $pdo;

    $notification_id = $_POST['notification_id'] ?? 0;

    try {
        $stmt = $pdo->prepare("
            UPDATE notifications 
            SET is_deleted = 1, deleted_at = NOW()
            WHERE notification_id = ?
        ");
        $result = $stmt->execute([$notification_id]);

        jsonResponse($result, $result ? '通知已刪除' : '刪除失敗');

    } catch (Exception $e) {
        jsonResponse(false, '刪除失敗: ' . $e->getMessage());
    }
}

function formatTimeAgo($datetime)
{
    if (!$datetime)
        return '剛剛';

    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) {
        return '剛剛';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return $minutes . '分鐘前';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . '小時前';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . '天前';
    } else {
        return date('Y-m-d', $timestamp);
    }
}

function toggleUploadZoneStatus()
{
    global $pdo;

    if (!checkUploadPermission()) {
        jsonResponse(false, '權限不足：僅限 會長/副會長 更改上傳區狀態');
        return;
    }

    $zone_id = $_POST['zone_id'] ?? 0;
    $is_active = $_POST['is_active'] ?? 1;

    $stmt = $pdo->prepare("
        UPDATE `file_upload_zones` 
        SET `is_active` = ? 
        WHERE `zone_id` = ?
    ");

    $result = $stmt->execute([$is_active, $zone_id]);

    jsonResponse($result, $result ? '狀態更新成功' : '狀態更新失敗');
}

function deleteUploadedFile()
{
    global $pdo;

    $upload_id = $_POST['upload_id'] ?? 0;

    // 先取得檔案路徑
    $stmt = $pdo->prepare("SELECT `image` FROM `student_uploads` WHERE `upload_id` = ?");
    $stmt->execute([$upload_id]);
    $file = $stmt->fetch();

    if ($file && file_exists($file['image'])) {
        // 刪除實體檔案
        unlink($file['image']);
    }

    // 刪除資料庫記錄
    $stmt = $pdo->prepare("DELETE FROM `student_uploads` WHERE `upload_id` = ?");
    $result = $stmt->execute([$upload_id]);

    jsonResponse($result, $result ? '檔案已刪除' : '刪除失敗');
}

function jsonResponse($success, $message, $data = null)
{
    header('Content-Type: application/json; charset=utf-8');

    $response = [
        'success' => $success,
        'message' => $message
    ];

    if ($data !== null) {
        $response['data'] = $data;
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

function isLoggedIn()
{
    $loggedIn = isset($_SESSION['user_id']) &&
        isset($_SESSION['role']) &&
        isset($_SESSION['account']);

    // 記錄檢查結果
    if (!$loggedIn) {
        error_log("isLoggedIn: FALSE - Session: " . json_encode($_SESSION));
    }

    return $loggedIn;
}

function getClubHistory()
{
    global $pdo;

    // 允許未登入用戶查看歷史，如果需要限制可自行打開下方註解
    // if (!isLoggedIn()) {
    //     jsonResponse(false, '請先登入');
    //     return;
    // }

    try {
        // 1. 取得所有屆別
        $stmt = $pdo->query("SELECT * FROM `club_terms` ORDER BY `start_date` DESC");
        $terms = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 2. 為每一屆取得對應的活動
        foreach ($terms as &$term) {
            $startDate = $term['start_date'];
            $endDate = $term['end_date'];

            $actStmt = $pdo->prepare("
                SELECT activity_id, activity_name, start_date, description, activity_type
                FROM `activities`
                WHERE `start_date` BETWEEN ? AND ?
                ORDER BY `start_date` DESC
            ");
            $actStmt->execute([$startDate, $endDate]);
            $term['activities'] = $actStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        jsonResponse(true, '取得成功', $terms);
    } catch (Exception $e) {
        jsonResponse(false, '取得失敗: ' . $e->getMessage());
    }
}

function addClubTerm()
{
    global $pdo;

    // 檢查權限 (僅限 admin 或 science_club)
    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $academic_year = $_POST['academic_year'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $president_name = $_POST['president_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $theme_color = $_POST['theme_color'] ?? 'purple';

    if (empty($academic_year) || empty($start_date) || empty($end_date)) {
        jsonResponse(false, '請填寫必要欄位 (學年度、開始日期、結束日期)');
        return;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO `club_terms` 
            (`academic_year`, `start_date`, `end_date`, `president_name`, `description`, `theme_color`)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $result = $stmt->execute([$academic_year, $start_date, $end_date, $president_name, $description, $theme_color]);

        jsonResponse($result, $result ? '新增成功' : '新增失敗');
    } catch (Exception $e) {
        jsonResponse(false, '新增失敗: ' . $e->getMessage());
    }
}

function updateClubTerm()
{
    global $pdo;

    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $term_id = $_POST['term_id'] ?? 0;
    $academic_year = $_POST['academic_year'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $president_name = $_POST['president_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $theme_color = $_POST['theme_color'] ?? 'purple';

    try {
        $stmt = $pdo->prepare("
            UPDATE `club_terms`
            SET `academic_year` = ?, `start_date` = ?, `end_date` = ?, 
                `president_name` = ?, `description` = ?, `theme_color` = ?
            WHERE `term_id` = ?
        ");
        $result = $stmt->execute([$academic_year, $start_date, $end_date, $president_name, $description, $theme_color, $term_id]);

        jsonResponse($result, $result ? '更新成功' : '更新失敗');
    } catch (Exception $e) {
        jsonResponse(false, '更新失敗: ' . $e->getMessage());
    }
}

function deleteClubTerm()
{
    global $pdo;

    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $term_id = $_POST['term_id'] ?? 0;

    try {
        $stmt = $pdo->prepare("DELETE FROM `club_terms` WHERE `term_id` = ?");
        $result = $stmt->execute([$term_id]);

        jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
    } catch (Exception $e) {
        jsonResponse(false, '刪除失敗: ' . $e->getMessage());
    }
}

// ==========================================
// 歷屆會史 - 卸任成員查詢
// ==========================================


// ==========================================
// 職務交接功能
// ==========================================

/**
 * 獲取當前用戶的交接資訊
 * 包含該用戶的職位、當前屆別、是否已指派接班人
 */
function getMyHandoverInfo()
{
    global $pdo;

    if (!isLoggedIn()) {
        jsonResponse(false, '請先登入');
        return;
    }

    $userId = $_SESSION['user_id'] ?? 0;
    $role = $_SESSION['role'] ?? '';

    // 只有科學會成員或管理員可以使用交接功能
    if ($role !== 'science_club' && $role !== 'admin') {
        jsonResponse(true, '無交接權限', ['has_position' => false]);
        return;
    }

    try {
        // 獲取用戶在 science_club_members 的資訊
        $stmt = $pdo->prepare("
            SELECT scm.*, scg.group_name, u.name as user_name, u.account
            FROM `science_club_members` scm
            LEFT JOIN `science_club_groups` scg ON scm.group_id = scg.group_id
            LEFT JOIN `user` u ON scm.user_id = u.id
            WHERE scm.user_id = ?
        ");
        $stmt->execute([$userId]);
        $memberInfo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$memberInfo) {
            jsonResponse(true, '無交接權限', ['has_position' => false]);
            return;
        }

        // 獲取當前屆別
        $termStmt = $pdo->query("SELECT * FROM `club_terms` WHERE `is_current` = 1 LIMIT 1");
        $currentTerm = $termStmt->fetch(PDO::FETCH_ASSOC);

        if (!$currentTerm) {
            // 如果沒有標記當前屆，取最新的
            $termStmt = $pdo->query("SELECT * FROM `club_terms` ORDER BY term_id DESC LIMIT 1");
            $currentTerm = $termStmt->fetch(PDO::FETCH_ASSOC);
        }

        $nextTermId = $currentTerm ? $currentTerm['term_id'] + 1 : 1;

        // 檢查是否已有交接記錄（我交接給別人）
        $handoverStmt = $pdo->prepare("
            SELECT hr.*, u.name as to_user_name, u.account as to_account, s.class
            FROM `handover_records` hr
            LEFT JOIN `user` u ON hr.to_user_id = u.id
            LEFT JOIN `student` s ON u.id = s.user_id
            WHERE hr.from_user_id = ? AND hr.position = ?
            ORDER BY hr.initiated_at DESC
            LIMIT 1
        ");
        $position = $memberInfo['position'] ?: $memberInfo['group_name'] ?: '成員';
        $handoverStmt->execute([$userId, $position]);
        $existingHandover = $handoverStmt->fetch(PDO::FETCH_ASSOC);

        // 檢查我是被誰交接的（別人交接給我）
        $receivedHandoverStmt = $pdo->prepare("
            SELECT hr.notes, u.name as from_user_name
            FROM `handover_records` hr
            LEFT JOIN `user` u ON hr.from_user_id = u.id
            WHERE hr.to_user_id = ? AND hr.status = 'completed'
            ORDER BY hr.initiated_at DESC
            LIMIT 1
        ");
        $receivedHandoverStmt->execute([$userId]);
        $receivedHandover = $receivedHandoverStmt->fetch(PDO::FETCH_ASSOC);

        $result = [
            'has_position' => true,
            'my_info' => [
                'user_id' => $userId,
                'name' => $memberInfo['user_name'] ?: $memberInfo['members_name'],
                'position' => $position,
                'group_name' => $memberInfo['group_name'],
                'group_id' => $memberInfo['group_id'],
                'is_current' => $memberInfo['is_current'] ?? 1,
                'term' => $currentTerm ? $currentTerm['term_id'] : 1,
                'class' => null
            ],
            'next_term' => $nextTermId,
            'next_officer' => null,
            'received_notes' => $receivedHandover ? $receivedHandover['notes'] : null,
            'from_user_name' => $receivedHandover ? $receivedHandover['from_user_name'] : null
        ];

        // 如果已有交接記錄且狀態不是 rejected，且用戶已卸任 (is_current == 0)
        // 這是為了防止之前的失敗操作導致 "is_current=1" 但 "handover_records 有資料" 的不一致狀態
        if ($existingHandover && $existingHandover['status'] !== 'rejected') {
            // 只有當確定已卸任，才視為交接完成
            if (isset($memberInfo['is_current']) && $memberInfo['is_current'] == 0) {
                $result['next_officer'] = [
                    'id' => $existingHandover['to_user_id'],
                    'name' => $existingHandover['to_user_name'],
                    'class' => $existingHandover['class'],
                    'notes' => $existingHandover['notes']
                ];
                $result['handover_status'] = $existingHandover['status'];
            }
        }

        jsonResponse(true, '獲取成功', $result);

    } catch (Exception $e) {
        error_log("getMyHandoverInfo error: " . $e->getMessage());
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

/**
 * 獲取交接候選人列表
 * 只返回相同職位的候選人（基於職位匹配限制）
 */
function getHandoverCandidates()
{
    global $pdo;

    if (!isLoggedIn()) {
        jsonResponse(false, '請先登入');
        return;
    }

    $userId = $_SESSION['user_id'] ?? 0;
    $role = $_SESSION['role'] ?? '';

    if ($role !== 'science_club' && $role !== 'admin') {
        jsonResponse(false, '權限不足');
        return;
    }

    try {
        // 獲取當前用戶的資訊 (removed position)
        $myInfoStmt = $pdo->prepare("
            SELECT scm.group_id, scg.group_name, scm.enrollment_year
            FROM `science_club_members` scm
            LEFT JOIN `science_club_groups` scg ON scm.group_id = scg.group_id
            WHERE scm.user_id = ?
        ");
        $myInfoStmt->execute([$userId]);
        $myInfo = $myInfoStmt->fetch(PDO::FETCH_ASSOC);

        $groupName = $myInfo['group_name'] ?? '';
        $groupId = $myInfo['group_id'] ?? null;
        $myEnrollmentYear = $myInfo['enrollment_year'] ?? null;
        // 使用組別名稱作為職位顯示
        $position = $groupName;

        // 獲取可選的入學年度列表（同組別的候選人，排除自己的年度）
        $yearsStmt = $pdo->prepare("
            SELECT DISTINCT scm.enrollment_year 
            FROM `science_club_members` scm
            WHERE scm.group_id = ? 
              AND scm.enrollment_year IS NOT NULL 
              AND (scm.user_id != ? OR scm.user_id IS NULL)
              AND (? IS NULL OR scm.enrollment_year != ?)
            ORDER BY scm.enrollment_year DESC
        ");
        $yearsStmt->execute([$groupId, $userId, $myEnrollmentYear, $myEnrollmentYear]);
        $availableYears = $yearsStmt->fetchAll(PDO::FETCH_COLUMN);

        // 獲取篩選年度（從 GET 參數）
        $filterYear = $_GET['enrollment_year'] ?? '';

        // 構建候選人查詢 SQL (removed position)
        $sql = "
            SELECT scm.member_id, scm.members_number as account, scm.members_name as name, 
                   scg.group_name as position, scm.user_id as id, scm.enrollment_year,
                   scg.group_name, scm.group_id,
                   u.name as user_name
            FROM `science_club_members` scm
            LEFT JOIN `science_club_groups` scg ON scm.group_id = scg.group_id
            LEFT JOIN `user` u ON scm.user_id = u.id
            WHERE scm.group_id = ? 
              AND (scm.user_id != ? OR scm.user_id IS NULL)
              AND scm.is_current != 0
        ";

        $params = [$groupId, $userId];

        // 如果當前用戶有入學年度，排除同年度的候選人
        if ($myEnrollmentYear) {
            $sql .= " AND (scm.enrollment_year IS NULL OR scm.enrollment_year != ?)";
            $params[] = $myEnrollmentYear;
        }

        // 如果有指定篩選年度，則只顯示該年度
        if (!empty($filterYear)) {
            $sql .= " AND scm.enrollment_year = ?";
            $params[] = $filterYear;
        }

        $sql .= " ORDER BY scm.enrollment_year DESC, scm.members_name";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 添加職位資訊到回應中供前端參考
        $result = [
            'candidates' => $candidates,
            'my_position' => $position,
            'my_group_name' => $groupName,
            'my_group_id' => $groupId,
            'my_enrollment_year' => $myEnrollmentYear,
            'available_years' => $availableYears,
            'message' => '請選擇同組別的接班人來繼承「' . $position . '」職位'
        ];

        jsonResponse(true, '獲取成功', $result);

    } catch (Exception $e) {
        error_log("getHandoverCandidates error: " . $e->getMessage());
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

/**
 * 發起職務交接
 * 驗證職位匹配並創建交接記錄
 */
function initiateHandover()
{
    global $pdo;

    if (!isLoggedIn()) {
        jsonResponse(false, '請先登入');
        return;
    }

    $userId = $_SESSION['user_id'] ?? 0;
    $role = $_SESSION['role'] ?? '';

    if ($role !== 'science_club' && $role !== 'admin') {
        jsonResponse(false, '權限不足');
        return;
    }

    $toUserId = intval($_POST['to_user_id'] ?? 0);
    $toMemberId = intval($_POST['to_member_id'] ?? 0);
    $position = trim($_POST['position'] ?? '');
    $groupName = trim($_POST['group_name'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // 如果沒有 user_id，嘗試用 member_id 查詢
    if (empty($toUserId) && !empty($toMemberId)) {
        $memberStmt = $pdo->prepare("SELECT user_id, members_name FROM `science_club_members` WHERE member_id = ?");
        $memberStmt->execute([$toMemberId]);
        $memberInfo = $memberStmt->fetch(PDO::FETCH_ASSOC);
        $toUserId = $memberInfo['user_id'] ?? 0;
    }

    if (empty($toUserId) && empty($toMemberId)) {
        jsonResponse(false, '請選擇接班人');
        return;
    }

    if ($toUserId == $userId && $toUserId != 0) {
        jsonResponse(false, '不能指派自己為接班人');
        return;
    }

    try {
        $pdo->beginTransaction();

        // 獲取當前屆別
        $termStmt = $pdo->query("SELECT * FROM `club_terms` WHERE `is_current` = 1 LIMIT 1");
        $currentTerm = $termStmt->fetch(PDO::FETCH_ASSOC);

        if (!$currentTerm) {
            $termStmt = $pdo->query("SELECT * FROM `club_terms` ORDER BY term_id DESC LIMIT 1");
            $currentTerm = $termStmt->fetch(PDO::FETCH_ASSOC);
        }

        $fromTermId = $currentTerm ? $currentTerm['term_id'] : 1;
        $toTermId = $fromTermId + 1;

        // 獲取交接者的職位資訊
        $myInfoStmt = $pdo->prepare("
            SELECT scg.group_name
            FROM `science_club_members` scm
            LEFT JOIN `science_club_groups` scg ON scm.group_id = scg.group_id
            WHERE scm.user_id = ?
        ");
        $myInfoStmt->execute([$userId]);
        $myInfo = $myInfoStmt->fetch(PDO::FETCH_ASSOC);

        $actualPosition = $position ?: $myInfo['group_name'] ?: '成員';
        $actualGroupName = $groupName ?: $myInfo['group_name'];

        // 檢查是否已有相同職位的交接記錄（pending 或 completed）
        $existingStmt = $pdo->prepare("
            SELECT handover_id FROM `handover_records`
            WHERE from_user_id = ? AND position = ? AND status IN ('pending', 'completed')
        ");
        $existingStmt->execute([$userId, $actualPosition]);

        if ($existingRecord = $existingStmt->fetch(PDO::FETCH_ASSOC)) {
            // 檢查是否為無效記錄（Zombie Record）
            // 如果記錄存在，但用戶仍是現任 (is_current = 1)，表示上次交接流程未完整執行（例如在最後一步更新狀態前失敗）
            $checkCurrentStmt = $pdo->prepare("SELECT is_current FROM `science_club_members` WHERE user_id = ?");
            $checkCurrentStmt->execute([$userId]);
            $isCurrent = $checkCurrentStmt->fetchColumn();

            if ($isCurrent == 1) {
                // 是無效記錄，刪除它並允許本次繼續
                $delStmt = $pdo->prepare("DELETE FROM `handover_records` WHERE handover_id = ?");
                $delStmt->execute([$existingRecord['handover_id']]);
            } else {
                // 是有效記錄（用戶已卸任），真的是重複操作
                if ($pdo->inTransaction())
                    $pdo->rollBack();
                jsonResponse(false, '此職位已有進行中或已完成的交接記錄');
                return;
            }
        }

        // 確保有下一屆的記錄
        $nextTermStmt = $pdo->prepare("SELECT term_id FROM `club_terms` WHERE term_id = ?");
        $nextTermStmt->execute([$toTermId]);

        if (!$nextTermStmt->fetch()) {
            // 創建下一屆
            $createTermStmt = $pdo->prepare("
                INSERT INTO `club_terms` (term_id, academic_year, start_date, end_date, president_name, is_current)
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 YEAR), DATE_ADD(NOW(), INTERVAL 2 YEAR), '待定', 0)
            ");
            $nextYear = date('Y') - 1911 + 1; // 民國年
            $createTermStmt->execute([$toTermId, $nextYear . '學年度']);
        }

        // 創建交接記錄
        $insertStmt = $pdo->prepare("
            INSERT INTO `handover_records` 
            (from_term_id, to_term_id, from_user_id, to_user_id, position, group_name, status, notes)
            VALUES (?, ?, ?, ?, ?, ?, 'completed', ?)
        ");
        $result = $insertStmt->execute([
            $fromTermId,
            $toTermId,
            $userId,
            $toUserId,
            $actualPosition,
            $actualGroupName,
            $notes
        ]);

        // 立即保存 handover_id（因為後續還有其他 INSERT 操作）
        $handoverId = $pdo->lastInsertId();

        if (!$result) {
            $pdo->rollBack();
            jsonResponse(false, '交接記錄創建失敗');
            return;
        }

        // 自動為接班人創建/更新科學會成員記錄
        $toUserStmt = $pdo->prepare("SELECT account, name FROM `user` WHERE id = ?");
        $toUserStmt->execute([$toUserId]);
        $toUser = $toUserStmt->fetch(PDO::FETCH_ASSOC);

        // 獲取交接者的 group_id 和 member_id
        $groupIdStmt = $pdo->prepare("SELECT member_id, group_id, enrollment_year FROM `science_club_members` WHERE user_id = ?");
        $groupIdStmt->execute([$userId]);
        $myMemberInfo = $groupIdStmt->fetch(PDO::FETCH_ASSOC);
        $groupId = $myMemberInfo ? $myMemberInfo['group_id'] : null;
        $myEnrollmentYear = $myMemberInfo ? $myMemberInfo['enrollment_year'] : null;

        // 情況1：接班人有 user 帳號
        if ($toUser) {
            // 檢查接班人是否已是科學會成員
            $checkMemberStmt = $pdo->prepare("SELECT member_id, enrollment_year FROM `science_club_members` WHERE user_id = ?");
            $checkMemberStmt->execute([$toUserId]);
            $existingMember = $checkMemberStmt->fetch(PDO::FETCH_ASSOC);

            if (!$existingMember) {
                // 新增為科學會成員
                $addMemberStmt = $pdo->prepare("
                    INSERT INTO `science_club_members` (members_number, members_name, group_id, user_id, is_current)
                    VALUES (?, ?, ?, ?, 1)
                ");
                $addMemberStmt->execute([
                    $toUser['account'],
                    $toUser['name'] ?: $toUser['account'],
                    $groupId,
                    $toUserId
                ]);
            } else {
                // 更新現有成員的職位，並設為現任
                $updateMemberStmt = $pdo->prepare("
                    UPDATE `science_club_members` SET group_id = ?, is_current = 1 WHERE user_id = ?
                ");
                $updateMemberStmt->execute([$groupId, $toUserId]);
            }
        }
        // 情況2：接班人沒有 user 帳號，使用 member_id 更新
        else if (!empty($toMemberId)) {
            $updateMemberStmt = $pdo->prepare("
                UPDATE `science_club_members` SET group_id = ?, is_current = 1 WHERE member_id = ?
            ");
            $updateMemberStmt->execute([$groupId, $toMemberId]);
        }

        // 為接班人添加 science_club 角色（只有有 user_id 的情況）
        if ($toUserId) {
            $roleStmt = $pdo->prepare("SELECT id FROM `roles` WHERE name = 'science_club'");
            $roleStmt->execute();
            $scienceClubRole = $roleStmt->fetch(PDO::FETCH_ASSOC);

            if ($scienceClubRole) {
                $checkRoleStmt = $pdo->prepare("
                    SELECT * FROM `user_roles` WHERE user_id = ? AND role_id = ?
                ");
                $checkRoleStmt->execute([$toUserId, $scienceClubRole['id']]);

                if (!$checkRoleStmt->fetch()) {
                    $addRoleStmt = $pdo->prepare("INSERT INTO `user_roles` (user_id, role_id) VALUES (?, ?)");
                    $addRoleStmt->execute([$toUserId, $scienceClubRole['id']]);
                }
            }
        }

        // ===== 交接者處理：移至卸任幹部組 =====
        // 1. 先記錄到 term_officers（歷屆幹部）
        $recordOfficerStmt = $pdo->prepare("
            INSERT INTO `term_officers` (term_id, user_id, member_name, position, group_name, enrollment_year)
            SELECT ?, ?, members_name, ?, ?, ?
            FROM `science_club_members` WHERE user_id = ?
        ");
        $recordOfficerStmt->execute([
            $fromTermId,
            $userId,
            $actualPosition,
            $actualGroupName,
            $myEnrollmentYear,
            $userId
        ]);

        // 2. 將交接者標記為卸任 (0)，保留原組別和職位權限狀態
        // 這樣可以透過 group_id + is_leader + enrollment_year 查詢歷屆幹部
        $updateFromMemberStmt = $pdo->prepare("
            UPDATE `science_club_members` 
            SET is_current = 0
            WHERE user_id = ?
        ");
        $updateFromMemberStmt->execute([$userId]);

        $pdo->commit();

        jsonResponse(true, '交接成功！', [
            'handover_id' => $handoverId,
            'to_user_id' => $toUserId
        ]);

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("initiateHandover error: " . $e->getMessage());
        jsonResponse(false, '交接失敗: ' . $e->getMessage());
    }
}

// ==========================================
// 歷屆會史詳細功能（幹部、金流、企劃書）
// ==========================================

/**
 * 獲取當前屆別資訊
 */
function getCurrentTerm()
{
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT * FROM `club_terms` WHERE `is_current` = 1 LIMIT 1");
        $term = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$term) {
            $stmt = $pdo->query("SELECT * FROM `club_terms` ORDER BY term_id DESC LIMIT 1");
            $term = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // 檢查當前用戶是否有編輯權限
        $canEdit = false;
        if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'science_club')) {
            $canEdit = true;
        }

        jsonResponse(true, '獲取成功', [
            'term' => $term,
            'can_edit' => $canEdit
        ]);
    } catch (Exception $e) {
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

/**
 * 獲取屆別幹部列表
 */
function getTermOfficers()
{
    global $pdo;

    $termId = $_GET['term_id'] ?? 0;

    try {
        $stmt = $pdo->prepare("
            SELECT * FROM `term_officers` 
            WHERE term_id = ?
            ORDER BY officer_id
        ");
        $stmt->execute([$termId]);
        $officers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        jsonResponse(true, '獲取成功', $officers);
    } catch (Exception $e) {
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

/**
 * 新增屆別幹部
 */
function addTermOfficer()
{
    global $pdo;

    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $termId = $_POST['term_id'] ?? 0;
    $memberName = trim($_POST['member_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $groupName = trim($_POST['group_name'] ?? '');
    $enrollmentYear = isset($_POST['enrollment_year']) && is_numeric($_POST['enrollment_year'])
        ? (int) $_POST['enrollment_year'] : null;
    $userId = $_POST['user_id'] ?? null;

    if (empty($termId) || empty($memberName) || empty($position)) {
        jsonResponse(false, '請填寫必要欄位');
        return;
    }

    // 檢查是否為當前屆別（只有當屆可編輯）
    $currentTermStmt = $pdo->query("SELECT term_id FROM `club_terms` WHERE `is_current` = 1 LIMIT 1");
    $currentTerm = $currentTermStmt->fetch(PDO::FETCH_ASSOC);

    // 管理員可以編輯任何屆別
    if ($_SESSION['role'] !== 'admin' && $currentTerm && $currentTerm['term_id'] != $termId) {
        jsonResponse(false, '只有當屆幹部可以編輯');
        return;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO `term_officers` (term_id, user_id, member_name, position, group_name, enrollment_year)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $result = $stmt->execute([$termId, $userId, $memberName, $position, $groupName, $enrollmentYear]);

        jsonResponse($result, $result ? '新增成功' : '新增失敗', ['officer_id' => $pdo->lastInsertId()]);
    } catch (Exception $e) {
        jsonResponse(false, '新增失敗: ' . $e->getMessage());
    }
}

/**
 * 刪除屆別幹部
 */
function deleteTermOfficer()
{
    global $pdo;

    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $officerId = $_POST['officer_id'] ?? 0;

    try {
        $stmt = $pdo->prepare("DELETE FROM `term_officers` WHERE officer_id = ?");
        $result = $stmt->execute([$officerId]);

        jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
    } catch (Exception $e) {
        jsonResponse(false, '刪除失敗: ' . $e->getMessage());
    }
}

/**
 * 獲取屆別金流記錄
 */
function getTermFinances()
{
    global $pdo;

    $termId = $_GET['term_id'] ?? 0;

    try {
        $stmt = $pdo->prepare("
            SELECT * FROM `term_finances` 
            WHERE term_id = ?
            ORDER BY finance_date DESC
        ");
        $stmt->execute([$termId]);
        $finances = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 計算總收入和總支出
        $totalIncome = 0;
        $totalExpense = 0;
        foreach ($finances as $f) {
            if ($f['finance_type'] === 'income') {
                $totalIncome += (float) $f['amount'];
            } else {
                $totalExpense += (float) $f['amount'];
            }
        }

        jsonResponse(true, '獲取成功', [
            'finances' => $finances,
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'balance' => $totalIncome - $totalExpense
        ]);
    } catch (Exception $e) {
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

/**
 * 新增金流記錄
 */
function addTermFinance()
{
    global $pdo;

    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $termId = $_POST['term_id'] ?? 0;
    $financeType = $_POST['finance_type'] ?? '';
    $amount = (float) ($_POST['amount'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $financeDate = $_POST['finance_date'] ?? date('Y-m-d');
    $createdBy = $_SESSION['account'] ?? '';

    if (empty($termId) || empty($financeType) || $amount <= 0 || empty($description)) {
        jsonResponse(false, '請填寫必要欄位');
        return;
    }

    if (!in_array($financeType, ['income', 'expense'])) {
        jsonResponse(false, '無效的金流類型');
        return;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO `term_finances` (term_id, finance_type, amount, description, finance_date, created_by)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $result = $stmt->execute([$termId, $financeType, $amount, $description, $financeDate, $createdBy]);

        jsonResponse($result, $result ? '新增成功' : '新增失敗', ['finance_id' => $pdo->lastInsertId()]);
    } catch (Exception $e) {
        jsonResponse(false, '新增失敗: ' . $e->getMessage());
    }
}

/**
 * 刪除金流記錄
 */
function deleteTermFinance()
{
    global $pdo;

    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $financeId = $_POST['finance_id'] ?? 0;

    try {
        $stmt = $pdo->prepare("DELETE FROM `term_finances` WHERE finance_id = ?");
        $result = $stmt->execute([$financeId]);

        jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
    } catch (Exception $e) {
        jsonResponse(false, '刪除失敗: ' . $e->getMessage());
    }
}

/**
 * 獲取屆別企劃書列表
 */
function getTermProposals()
{
    global $pdo;

    $termId = $_GET['term_id'] ?? 0;

    try {
        $stmt = $pdo->prepare("
            SELECT * FROM `term_proposals` 
            WHERE term_id = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$termId]);
        $proposals = $stmt->fetchAll(PDO::FETCH_ASSOC);

        jsonResponse(true, '獲取成功', $proposals);
    } catch (Exception $e) {
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

/**
 * 新增企劃書
 */
function addTermProposal()
{
    global $pdo;

    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $termId = $_POST['term_id'] ?? 0;
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $createdBy = $_SESSION['account'] ?? '';

    if (empty($termId) || empty($title)) {
        jsonResponse(false, '請填寫必要欄位');
        return;
    }

    // 處理檔案上傳
    $filePath = null;
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/proposals/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['file']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
            $filePath = $targetPath;
        }
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO `term_proposals` (term_id, title, file_path, description, created_by)
            VALUES (?, ?, ?, ?, ?)
        ");
        $result = $stmt->execute([$termId, $title, $filePath, $description, $createdBy]);

        jsonResponse($result, $result ? '新增成功' : '新增失敗', ['proposal_id' => $pdo->lastInsertId()]);
    } catch (Exception $e) {
        jsonResponse(false, '新增失敗: ' . $e->getMessage());
    }
}

/**
 * 刪除企劃書
 */
function deleteTermProposal()
{
    global $pdo;

    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $proposalId = $_POST['proposal_id'] ?? 0;

    try {
        // 先獲取檔案路徑
        $stmt = $pdo->prepare("SELECT file_path FROM `term_proposals` WHERE proposal_id = ?");
        $stmt->execute([$proposalId]);
        $proposal = $stmt->fetch(PDO::FETCH_ASSOC);

        // 刪除檔案
        if ($proposal && $proposal['file_path'] && file_exists($proposal['file_path'])) {
            unlink($proposal['file_path']);
        }

        // 刪除記錄
        $stmt = $pdo->prepare("DELETE FROM `term_proposals` WHERE proposal_id = ?");
        $result = $stmt->execute([$proposalId]);

        jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
    } catch (Exception $e) {
        jsonResponse(false, '刪除失敗: ' . $e->getMessage());
    }
}

/**
 * 檢查當前用戶是否有職位（用於前端導航欄條件顯示）
 */
function checkHasPosition()
{
    global $pdo;

    if (!isLoggedIn()) {
        jsonResponse(true, '未登入', ['has_position' => false]);
        return;
    }

    $userId = $_SESSION['user_id'] ?? 0;
    $role = $_SESSION['role'] ?? '';

    // 只有科學會成員才需要檢查
    if ($role !== 'science_club' && $role !== 'admin') {
        jsonResponse(true, '非科學會成員', ['has_position' => false]);
        return;
    }

    try {
        $stmt = $pdo->prepare("
            SELECT position, scg.group_name
            FROM `science_club_members` scm
            LEFT JOIN `science_club_groups` scg ON scm.group_id = scg.group_id
            WHERE scm.user_id = ?
        ");
        $stmt->execute([$userId]);
        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        // 有職位欄位且不為空才算有職位
        $hasPosition = $member && !empty($member['position']);

        jsonResponse(true, '檢查成功', [
            'has_position' => $hasPosition,
            'position' => $member['position'] ?? null,
            'group_name' => $member['group_name'] ?? null
        ]);

    } catch (Exception $e) {
        jsonResponse(false, '檢查失敗: ' . $e->getMessage());
    }
}
/**
 * 獲取歷屆會史列表
 */
function getClubHistory_DUP()
{
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT * FROM `club_terms` ORDER BY term_id DESC");
        $terms = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($terms as &$term) {
            // 獲取該屆活動
            if (!empty($term['start_date']) && !empty($term['end_date'])) {
                $actStmt = $pdo->prepare("SELECT * FROM `activities` WHERE start_date BETWEEN ? AND ? ORDER BY start_date DESC");
                $actStmt->execute([$term['start_date'], $term['end_date']]);
                $term['activities'] = $actStmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $term['activities'] = [];
            }
        }
        jsonResponse(true, '獲取成功', $terms);
    } catch (Exception $e) {
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

/**
 * 新增屆別
 */
function addClubTerm_DUP()
{
    global $pdo;
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        jsonResponse(false, '權限不足 (僅管理員可新增屆別)');
        return;
    }

    $academicYear = trim($_POST['academic_year'] ?? '');
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $presidentName = trim($_POST['president_name'] ?? '');
    $themeColor = $_POST['theme_color'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if (empty($academicYear) || empty($startDate) || empty($endDate)) {
        jsonResponse(false, '請填寫必要欄位');
        return;
    }

    try {
        // 自動計算下一屆 term_id
        $maxStmt = $pdo->query("SELECT MAX(term_id) FROM `club_terms`");
        $maxId = $maxStmt->fetchColumn();
        $newTermId = ($maxId) ? $maxId + 1 : 1;

        $stmt = $pdo->prepare("
            INSERT INTO `club_terms` (term_id, academic_year, start_date, end_date, president_name, theme_color, description, is_current)
            VALUES (?, ?, ?, ?, ?, ?, ?, 0)
        ");
        $result = $stmt->execute([$newTermId, $academicYear, $startDate, $endDate, $presidentName, $themeColor, $description]);

        jsonResponse($result, $result ? '新增成功' : '新增失敗');
    } catch (Exception $e) {
        jsonResponse(false, '新增失敗: ' . $e->getMessage());
    }
}

/**
 * 更新屆別
 */
function updateClubTerm_DUP()
{
    global $pdo;
    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $termId = $_POST['term_id'] ?? 0;
    $academicYear = trim($_POST['academic_year'] ?? '');
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $presidentName = trim($_POST['president_name'] ?? '');
    $themeColor = $_POST['theme_color'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if (empty($termId)) {
        jsonResponse(false, '無效的屆別 ID');
        return;
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE `club_terms` 
            SET academic_year = ?, start_date = ?, end_date = ?, president_name = ?, theme_color = ?, description = ?
            WHERE term_id = ?
        ");
        $result = $stmt->execute([$academicYear, $startDate, $endDate, $presidentName, $themeColor, $description, $termId]);

        jsonResponse($result, $result ? '更新成功' : '更新失敗');
    } catch (Exception $e) {
        jsonResponse(false, '更新失敗: ' . $e->getMessage());
    }
}

/**
 * 刪除屆別
 */
function deleteClubTerm_DUP()
{
    global $pdo;
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        jsonResponse(false, '權限不足 (僅管理員可刪除)');
        return;
    }

    $termId = $_POST['term_id'] ?? 0;

    try {
        // 先刪除關聯資料 (如果沒有設定 FK CASCADE)
        $pdo->prepare("DELETE FROM `term_officers` WHERE term_id = ?")->execute([$termId]);
        $pdo->prepare("DELETE FROM `term_finances` WHERE term_id = ?")->execute([$termId]);
        $pdo->prepare("DELETE FROM `term_proposals` WHERE term_id = ?")->execute([$termId]);

        $stmt = $pdo->prepare("DELETE FROM `club_terms` WHERE term_id = ?");
        $result = $stmt->execute([$termId]);

        jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
    } catch (Exception $e) {
        jsonResponse(false, '刪除失敗: ' . $e->getMessage());
    }
}

/**
 * 獲取屆別幹部列表
 */
function getTermOfficers_DUP()
{
    global $pdo;
    $termId = $_GET['term_id'] ?? 0;
    try {
        $stmt = $pdo->prepare("SELECT * FROM `term_officers` WHERE term_id = ?");
        $stmt->execute([$termId]);
        jsonResponse(true, '獲取成功', $stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (Exception $e) {
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

/**
 * 新增屆別幹部
 */
function addTermOfficer_DUP()
{
    global $pdo;
    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }

    $termId = $_POST['term_id'] ?? 0;
    $memberName = trim($_POST['member_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $groupName = trim($_POST['group_name'] ?? '');
    $enrollmentYear = $_POST['enrollment_year'] ?? null;

    if (empty($termId) || empty($memberName) || empty($position)) {
        jsonResponse(false, '請填寫必要欄位');
        return;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO `term_officers` (term_id, member_name, position, group_name, enrollment_year)
            VALUES (?, ?, ?, ?, ?)
        ");
        $result = $stmt->execute([$termId, $memberName, $position, $groupName, $enrollmentYear]);
        jsonResponse($result, $result ? '新增成功' : '新增失敗');
    } catch (Exception $e) {
        jsonResponse(false, '新增失敗: ' . $e->getMessage());
    }
}

/**
 * 刪除屆別幹部
 */
function deleteTermOfficer_DUP()
{
    global $pdo;
    if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'science_club')) {
        jsonResponse(false, '權限不足');
        return;
    }
    $officerId = $_POST['officer_id'] ?? 0;
    try {
        $stmt = $pdo->prepare("DELETE FROM `term_officers` WHERE officer_id = ?");
        $result = $stmt->execute([$officerId]);
        jsonResponse($result, $result ? '刪除成功' : '刪除失敗');
    } catch (Exception $e) {
        jsonResponse(false, '刪除失敗: ' . $e->getMessage());
    }
}

/**
 * 獲取屆別金流列表
 */
function getTermFinances_DUP()
{
    global $pdo;
    $termId = $_GET['term_id'] ?? 0;
    try {
        $stmt = $pdo->prepare("SELECT * FROM `term_finances` WHERE term_id = ? ORDER BY finance_date DESC");
        $stmt->execute([$termId]);
        jsonResponse(true, '獲取成功', $stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (Exception $e) {
        jsonResponse(false, '獲取失敗: ' . $e->getMessage());
    }
}

?>