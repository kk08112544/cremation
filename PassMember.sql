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

 Date: 30/12/2025 10:18:51
*/


-- ----------------------------
-- Table structure for PassMember
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[PassMember]') AND type IN ('U'))
	DROP TABLE [dbo].[PassMember]
GO

CREATE TABLE [dbo].[PassMember] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [memberId] int  NOT NULL,
  [deathAt] datetime  NULL,
  [createdAt] datetime DEFAULT getdate() NOT NULL,
  [deletedAt] datetime  NULL
)
GO

ALTER TABLE [dbo].[PassMember] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Auto increment value for PassMember
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[PassMember]', RESEED, 8)
GO

