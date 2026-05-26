/*
 Navicat Premium Dump SQL

 Source Server         : practice1
 Source Server Type    : SQL Server
 Source Server Version : 17001000 (17.00.1000)
 Source Host           : localhost:1433
 Source Catalog        : Test
 Source Schema         : dbo

 Target Server Type    : SQL Server
 Target Server Version : 17001000 (17.00.1000)
 File Encoding         : 65001

 Date: 18/12/2025 10:20:22
*/


-- ----------------------------
-- Table structure for Member
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[Member]') AND type IN ('U'))
	DROP TABLE [dbo].[Member]
GO

CREATE TABLE [dbo].[Member] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [idCard] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [department] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [dateOfBirth] datetime2(7)  NOT NULL,
  [yearofBirth] int  NOT NULL,
  [ageMember] int  NOT NULL,
  [dateofApply] datetime2(7) DEFAULT getdate() NOT NULL,
  [ageofApply] int  NOT NULL,
  [workingYear] datetime2(7)  NOT NULL,
  [address] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [telephone] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [depositType] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [mark] nvarchar(1000) COLLATE Thai_100_CI_AS  NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [deletedAt] datetime2(7)  NULL,
  [govType] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [fileUrl] varchar(255) COLLATE Thai_100_CI_AS  NULL,
  [deathAt] datetime  NULL,
  [memberId] varchar(100) COLLATE Thai_100_CI_AS  NULL,
  [firstName] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [lastName] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [sex] varchar(10) COLLATE Thai_100_CI_AS  NOT NULL
)
GO

ALTER TABLE [dbo].[Member] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of Member
-- ----------------------------
SET IDENTITY_INSERT [dbo].[Member] ON
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'4', N'1234567890123', N'กกจ', N'1995-07-01 00:00:00.0000000', N'1995', N'30', N'2025-12-01 00:00:00.0000000', N'30', N'2025-12-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0971241688', N'รับราชการ', N'', N'2025-12-16 13:57:48.2133333', N'2025-12-16 13:57:48.0000000', N'2025-12-18 10:14:06.0000000', N'ข้าราชการ', N'uploads/1765868268_15011________________________________________________________________________________________________________________________________________API___________________.pdf', NULL, N'1995000000', N'เอ', N'แอนด์', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'5', N'1234567891235', N'ศทส', N'1989-07-12 00:00:00.0000000', N'1989', N'36', N'2025-12-01 00:00:00.0000000', N'36', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0987561234', N'รับราชการ', N'', N'2025-12-16 14:24:29.5366667', N'2025-12-16 14:24:29.0000000', NULL, N'ข้าราชการ', N'uploads/1765869869_15011________________________________________________________________________________________________________________________________________API___________________.pdf', NULL, N'1989000005', N'บี', N'เบริ์ด', N'female')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'6', N'9876543210321', N'ศทส', N'1998-06-03 00:00:00.0000000', N'1998', N'27', N'2025-12-01 00:00:00.0000000', N'27', N'2025-12-01 00:00:00.0000000', N'40/78 กทม', N'0971241688', N'รับราชการ', N'พนักงานราชการ ศทส', N'2025-12-16 15:44:16.2100000', N'2025-12-16 15:44:16.0000000', NULL, N'พนักงานราชการ', N'uploads/1765874656____________________________________________686.pdf', NULL, N'GE68000000001', N'ซี', N'แคท', N'female')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'8', N'2513694568523', N'กกจ', N'1997-08-07 00:00:00.0000000', N'1997', N'28', N'2025-12-01 00:00:00.0000000', N'28', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'026354789', N'รับราชการ', N'', N'2025-12-16 15:57:32.9800000', N'2025-12-16 15:57:32.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1765875452_15011________________________________________________________________________________________________________________________________________API___________________.pdf', NULL, N'NM68000000001', N'ดี', N'ดี', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'9', N'1234567891234', N'กกจ', N'2002-01-01 00:00:00.0000000', N'2002', N'0', N'2025-12-01 00:00:00.0000000', N'23', N'2025-12-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0985631235', N'รับราชการ', N'', N'2025-12-17 14:25:30.1266667', N'2025-12-17 14:25:30.0000000', NULL, N'ข้าราชการ', N'uploads/1765956330_register_no-code.pdf', NULL, N'CS68000000003', N'เอฟ', N'ซี', N'female')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'10', N'1234566987456', N'กกจ', N'1993-11-08 00:00:00.0000000', N'1993', N'0', N'2025-12-01 00:00:00.0000000', N'32', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631258', N'รับราชการ', N'', N'2025-12-18 08:47:06.9133333', N'2025-12-18 08:47:06.0000000', N'2025-12-18 09:54:20.0000000', N'ข้าราชการ', N'uploads/1766022426___________________________________________________________________________________________________________________________________________________________________________1_.pdf', NULL, N'CS68000000004', N'Alien', N'Toxicdormitory', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'11', N'1234566987457', N'กกจ', N'1993-11-08 00:00:00.0000000', N'1993', N'0', N'2025-12-01 00:00:00.0000000', N'32', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631256', N'รับราชการ', N'', N'2025-12-18 08:47:18.7500000', N'2025-12-18 08:47:18.0000000', N'2025-12-18 09:57:10.0000000', N'ข้าราชการ', N'uploads/1766022438___________________________________________________________________________________________________________________________________________________________________________1_.pdf', NULL, N'CS68000000005', N'Alien', N'Toxicdormitory', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'12', N'1234566987457', N'กกจ', N'1993-11-08 00:00:00.0000000', N'1993', N'0', N'2025-12-01 00:00:00.0000000', N'32', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631256', N'รับราชการ', N'', N'2025-12-18 08:49:22.8733333', N'2025-12-18 08:49:22.0000000', N'2025-12-18 09:58:23.0000000', N'ข้าราชการ', N'uploads/1766022562___________________________________________________________________________________________________________________________________________________________________________1_.pdf', NULL, N'CS68000000006', N'Alien', N'Toxicdormitory', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'13', N'1234566987457', N'กกจ', N'1993-11-08 00:00:00.0000000', N'1993', N'0', N'2025-12-01 00:00:00.0000000', N'32', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631256', N'รับราชการ', N'', N'2025-12-18 08:49:25.0966667', N'2025-12-18 08:49:25.0000000', N'2025-12-18 09:57:06.0000000', N'ข้าราชการ', N'uploads/1766022565___________________________________________________________________________________________________________________________________________________________________________1_.pdf', NULL, N'CS68000000007', N'Alien', N'Toxicdormitory', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'14', N'1234566987457', N'กกจ', N'1993-11-08 00:00:00.0000000', N'1993', N'0', N'2025-12-01 00:00:00.0000000', N'32', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631256', N'รับราชการ', N'', N'2025-12-18 08:50:53.0233333', N'2025-12-18 08:50:53.0000000', N'2025-12-18 09:54:16.0000000', N'ข้าราชการ', NULL, NULL, N'CS68000000008', N'Alien', N'Toxicdormitory', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'15', N'1234566987754', N'กกจ', N'1993-11-08 00:00:00.0000000', N'1993', N'0', N'2025-12-01 00:00:00.0000000', N'32', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879634587', N'รับราชการ', N'', N'2025-12-18 08:51:44.1000000', N'2025-12-18 08:51:44.0000000', N'2025-12-18 09:56:31.0000000', N'ข้าราชการ', NULL, NULL, N'CS68000000009', N'Alien', N'Toxicdormitory', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'25', N'1234566987680', N'กกจ', N'1993-11-08 00:00:00.0000000', N'1993', N'0', N'2025-12-01 00:00:00.0000000', N'32', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879634503', N'รับราชการ', N'', N'2025-12-18 09:20:23.7433333', N'2025-12-18 09:20:23.0000000', NULL, N'ข้าราชการ', NULL, NULL, N'CS68000000010', N'นาย เอฟ', N'ซี', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'26', N'1234567896987', N'ศทส', N'1967-07-08 00:00:00.0000000', N'1967', N'0', N'2025-10-01 00:00:00.0000000', N'58', N'2025-10-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025457896', N'รับราชการ', N'', N'2025-12-18 09:25:22.2533333', N'2025-12-18 09:25:22.0000000', NULL, N'ข้าราชการ', NULL, NULL, N'CS68000000011', N'นำชัย', N'มโนลีวัฒนกุล', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'27', N'1234567896123', N'กกจ', N'1999-07-01 00:00:00.0000000', N'1999', N'0', N'2025-12-01 00:00:00.0000000', N'26', N'2025-12-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'026547891', N'รับราชการ', N'', N'2025-12-18 09:37:01.8366667', N'2025-12-18 09:37:01.0000000', NULL, N'ข้าราชการ', NULL, NULL, N'CS68000000012', N'ฟาดา', N'นิยมเดชา', N'female')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'28', N'1839900670109', N'ศทส', N'2000-01-01 00:00:00.0000000', N'2000', N'0', N'2025-12-01 00:00:00.0000000', N'25', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'4569871230412', N'รับราชการ', N'', N'2025-12-18 10:11:32.3500000', N'2025-12-18 10:11:32.0000000', N'2025-12-18 10:14:20.0000000', N'พนักงานราชการ', NULL, NULL, N'GE68000000002', N'Alien Boss', N'Toxicdormitory', N'male')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'29', N'1234567890582', N'กกจ', N'1977-10-01 00:00:00.0000000', N'1977', N'0', N'2025-12-01 00:00:00.0000000', N'48', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'026351236', N'รับราชการ', N'', N'2025-12-18 10:12:37.6433333', N'2025-12-18 10:12:37.0000000', N'2025-12-18 10:14:18.0000000', N'พนักงานราชการ', NULL, NULL, N'GE68000000003', N'Alien Lek', N'Toxicdormitory', N'female')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [yearofBirth], [ageMember], [dateofApply], [ageofApply], [workingYear], [address], [telephone], [depositType], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [deathAt], [memberId], [firstName], [lastName], [sex]) VALUES (N'30', N'1234567890523', N'กกจ', N'1971-12-01 00:00:00.0000000', N'1971', N'0', N'2025-12-01 00:00:00.0000000', N'54', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'023645124', N'รับราชการ', N'', N'2025-12-18 10:14:00.9100000', N'2025-12-18 10:14:00.0000000', N'2025-12-18 10:14:16.0000000', N'พนักงานราชการ', NULL, NULL, N'GE68000000004', N'Alien', N'Toxicdormitory', N'female')
GO

SET IDENTITY_INSERT [dbo].[Member] OFF
GO


-- ----------------------------
-- Table structure for memberGive
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[memberGive]') AND type IN ('U'))
	DROP TABLE [dbo].[memberGive]
GO

CREATE TABLE [dbo].[memberGive] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [userId] int  NOT NULL,
  [relation] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7)  NOT NULL,
  [deletedAt] datetime2(7)  NULL,
  [firstName] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [lastName] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL
)
GO

ALTER TABLE [dbo].[memberGive] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of memberGive
-- ----------------------------
SET IDENTITY_INSERT [dbo].[memberGive] ON
GO

INSERT INTO [dbo].[memberGive] ([id], [userId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName]) VALUES (N'12', N'25', N'Alien', N'2025-12-18 09:20:23.0000000', N'2025-12-18 09:20:23.0000000', NULL, N'Alien Lek', N'Toxicdormitory')
GO

INSERT INTO [dbo].[memberGive] ([id], [userId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName]) VALUES (N'13', N'26', N'น้องชาย', N'2025-12-18 09:25:22.0000000', N'2025-12-18 09:25:22.0000000', NULL, N'นำทาง', N'มโนลีวัฒนกุล')
GO

INSERT INTO [dbo].[memberGive] ([id], [userId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName]) VALUES (N'14', N'26', N'น้องชาย', N'2025-12-18 09:25:22.0000000', N'2025-12-18 09:25:22.0000000', NULL, N'นำหน้า', N'มโนลีวัฒนกุล')
GO

INSERT INTO [dbo].[memberGive] ([id], [userId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName]) VALUES (N'15', N'27', N'น้องสาว', N'2025-12-18 09:37:01.0000000', N'2025-12-18 09:37:01.0000000', NULL, N'ศรัญญา', N'วาเลนไทน์')
GO

INSERT INTO [dbo].[memberGive] ([id], [userId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName]) VALUES (N'16', N'27', N'น้องสาว', N'2025-12-18 09:37:01.0000000', N'2025-12-18 09:37:01.0000000', NULL, N'วรินทร', N'ชุมพล')
GO

SET IDENTITY_INSERT [dbo].[memberGive] OFF
GO


-- ----------------------------
-- Table structure for OECMs_ThaiAmphures
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[OECMs_ThaiAmphures]') AND type IN ('U'))
	DROP TABLE [dbo].[OECMs_ThaiAmphures]
GO

CREATE TABLE [dbo].[OECMs_ThaiAmphures] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [name_th] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [name_en] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [province_id] int  NOT NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7)  NOT NULL,
  [deletedAt] datetime2(7)  NULL
)
GO

ALTER TABLE [dbo].[OECMs_ThaiAmphures] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of OECMs_ThaiAmphures
-- ----------------------------
SET IDENTITY_INSERT [dbo].[OECMs_ThaiAmphures] ON
GO

SET IDENTITY_INSERT [dbo].[OECMs_ThaiAmphures] OFF
GO


-- ----------------------------
-- Table structure for OECMs_ThaiGeographies
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[OECMs_ThaiGeographies]') AND type IN ('U'))
	DROP TABLE [dbo].[OECMs_ThaiGeographies]
GO

CREATE TABLE [dbo].[OECMs_ThaiGeographies] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [name] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL
)
GO

ALTER TABLE [dbo].[OECMs_ThaiGeographies] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of OECMs_ThaiGeographies
-- ----------------------------
SET IDENTITY_INSERT [dbo].[OECMs_ThaiGeographies] ON
GO

SET IDENTITY_INSERT [dbo].[OECMs_ThaiGeographies] OFF
GO


-- ----------------------------
-- Table structure for OECMs_ThaiProvinces
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[OECMs_ThaiProvinces]') AND type IN ('U'))
	DROP TABLE [dbo].[OECMs_ThaiProvinces]
GO

CREATE TABLE [dbo].[OECMs_ThaiProvinces] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [name_en] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [name_th] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [geography_id] int  NOT NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7)  NOT NULL,
  [deletedAt] datetime2(7)  NULL
)
GO

ALTER TABLE [dbo].[OECMs_ThaiProvinces] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of OECMs_ThaiProvinces
-- ----------------------------
SET IDENTITY_INSERT [dbo].[OECMs_ThaiProvinces] ON
GO

SET IDENTITY_INSERT [dbo].[OECMs_ThaiProvinces] OFF
GO


-- ----------------------------
-- Table structure for OECMs_ThaiTambons
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[OECMs_ThaiTambons]') AND type IN ('U'))
	DROP TABLE [dbo].[OECMs_ThaiTambons]
GO

CREATE TABLE [dbo].[OECMs_ThaiTambons] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [zip_code] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [name_en] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [name_th] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [amphure_id] int  NOT NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7)  NOT NULL,
  [deletedAt] datetime2(7)  NULL
)
GO

ALTER TABLE [dbo].[OECMs_ThaiTambons] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of OECMs_ThaiTambons
-- ----------------------------
SET IDENTITY_INSERT [dbo].[OECMs_ThaiTambons] ON
GO

SET IDENTITY_INSERT [dbo].[OECMs_ThaiTambons] OFF
GO


-- ----------------------------
-- Table structure for PER_ORG_FOR_FR
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[PER_ORG_FOR_FR]') AND type IN ('U'))
	DROP TABLE [dbo].[PER_ORG_FOR_FR]
GO

CREATE TABLE [dbo].[PER_ORG_FOR_FR] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [ORG_ID] int  NOT NULL,
  [ORG_CODE] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_NAME] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_ZONE] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_ADDR1] nvarchar(1000) COLLATE Thai_100_CI_AS  NULL,
  [ORG_PHONE] nvarchar(1000) COLLATE Thai_100_CI_AS  NULL,
  [ORG_EMAIL] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [PROVINCE_ID] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_ID_REF] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_ORDER] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_GROUP] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_TYPE] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL
)
GO

ALTER TABLE [dbo].[PER_ORG_FOR_FR] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of PER_ORG_FOR_FR
-- ----------------------------
SET IDENTITY_INSERT [dbo].[PER_ORG_FOR_FR] ON
GO

SET IDENTITY_INSERT [dbo].[PER_ORG_FOR_FR] OFF
GO


-- ----------------------------
-- Table structure for users
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[users]') AND type IN ('U'))
	DROP TABLE [dbo].[users]
GO

CREATE TABLE [dbo].[users] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [firstName] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [lastName] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [idCard] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [phoneNumber] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [password] nvarchar(255) COLLATE Thai_100_CI_AS  NOT NULL,
  [role] nvarchar(100) COLLATE Thai_100_CI_AS DEFAULT 'benefit' NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NULL,
  [updatedAt] datetime2(7) DEFAULT getdate() NULL,
  [deletedAt] datetime2(7)  NULL
)
GO

ALTER TABLE [dbo].[users] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of users
-- ----------------------------
SET IDENTITY_INSERT [dbo].[users] ON
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt]) VALUES (N'1', N'สุวรา', N'สังข์ทอง', N'1839900670109', N'0994874865', N'$2y$10$tK9GB9IqZcobP2oicdBOAuGmJk3/xik8L/jhJFdX1H/k/H3Dqscde', N'benefit', N'2025-12-15 08:25:06.9200000', N'2025-12-15 08:25:06.9200000', NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt]) VALUES (N'2', N'Alien Lek', N'Toxicdormitory', N'1234567891235', N'025453698', N'$2y$10$s/Kp7OVGGdh7AXdzedqbAO4NvygG21FAqzWcMJ/ajyYFe2yYQYQYi', N'benefit', N'2025-12-15 08:43:58.3100000', N'2025-12-15 08:43:58.3100000', NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt]) VALUES (N'3', N'Alien Boss', N'Toxicdormitory', N'12345678912345', N'0971241688', N'$2y$10$XrOqyWonNnEDd1PxpC9OuOS0BdsFhUs/dKdkPu7/hCTQRLP1B9PGy', N'benefit', N'2025-12-15 09:08:29.8700000', N'2025-12-15 09:08:29.8700000', NULL)
GO

SET IDENTITY_INSERT [dbo].[users] OFF
GO


-- ----------------------------
-- Auto increment value for Member
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[Member]', RESEED, 30)
GO


-- ----------------------------
-- Checks structure for table Member
-- ----------------------------
ALTER TABLE [dbo].[Member] ADD CONSTRAINT [CK_Member_sex] CHECK ([sex]='female' OR [sex]='male')
GO

ALTER TABLE [dbo].[Member] ADD CONSTRAINT [CK__Member__govType__66EA454A] CHECK ([govType]='สมาชิกนอกราชการ' OR [govType]='ลูกจ้างประจำบำเหน็จรายเดือน' OR [govType]='ข้าราชการบำนาญ' OR [govType]='พนักงานราชการ' OR [govType]='ลูกจ้างประจำ' OR [govType]='ข้าราชการ')
GO


-- ----------------------------
-- Primary Key structure for table Member
-- ----------------------------
ALTER TABLE [dbo].[Member] ADD CONSTRAINT [Member_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for memberGive
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[memberGive]', RESEED, 16)
GO


-- ----------------------------
-- Primary Key structure for table memberGive
-- ----------------------------
ALTER TABLE [dbo].[memberGive] ADD CONSTRAINT [memberGive_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for OECMs_ThaiAmphures
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[OECMs_ThaiAmphures]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table OECMs_ThaiAmphures
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiAmphures] ADD CONSTRAINT [OECMs_ThaiAmphures_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for OECMs_ThaiGeographies
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[OECMs_ThaiGeographies]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table OECMs_ThaiGeographies
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiGeographies] ADD CONSTRAINT [OECMs_ThaiGeographies_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for OECMs_ThaiProvinces
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[OECMs_ThaiProvinces]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table OECMs_ThaiProvinces
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiProvinces] ADD CONSTRAINT [OECMs_ThaiProvinces_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for OECMs_ThaiTambons
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[OECMs_ThaiTambons]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table OECMs_ThaiTambons
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiTambons] ADD CONSTRAINT [OECMs_ThaiTambons_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for PER_ORG_FOR_FR
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[PER_ORG_FOR_FR]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table PER_ORG_FOR_FR
-- ----------------------------
ALTER TABLE [dbo].[PER_ORG_FOR_FR] ADD CONSTRAINT [PER_ORG_FOR_FR_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for users
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[users]', RESEED, 3)
GO


-- ----------------------------
-- Foreign Keys structure for table memberGive
-- ----------------------------
ALTER TABLE [dbo].[memberGive] ADD CONSTRAINT [memberGive_memberId_fkey] FOREIGN KEY ([userId]) REFERENCES [dbo].[Member] ([id]) ON DELETE NO ACTION ON UPDATE CASCADE
GO


-- ----------------------------
-- Foreign Keys structure for table OECMs_ThaiAmphures
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiAmphures] ADD CONSTRAINT [OECMs_ThaiAmphures_province_id_fkey] FOREIGN KEY ([province_id]) REFERENCES [dbo].[OECMs_ThaiProvinces] ([id]) ON DELETE NO ACTION ON UPDATE CASCADE
GO


-- ----------------------------
-- Foreign Keys structure for table OECMs_ThaiProvinces
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiProvinces] ADD CONSTRAINT [OECMs_ThaiProvinces_geography_id_fkey] FOREIGN KEY ([geography_id]) REFERENCES [dbo].[OECMs_ThaiGeographies] ([id]) ON DELETE NO ACTION ON UPDATE CASCADE
GO


-- ----------------------------
-- Foreign Keys structure for table OECMs_ThaiTambons
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiTambons] ADD CONSTRAINT [OECMs_ThaiTambons_amphure_id_fkey] FOREIGN KEY ([amphure_id]) REFERENCES [dbo].[OECMs_ThaiAmphures] ([id]) ON DELETE NO ACTION ON UPDATE CASCADE
GO

