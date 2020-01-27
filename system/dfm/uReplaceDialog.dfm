object fmReplaceDialog: TForm
  Left = 10
  Top = 10
  BorderStyle = bsToolWindow
  Caption = '{Find}'
  ClientHeight = 140
  ClientWidth = 424
  Color = clWhite
  Font.Charset = DEFAULT_CHARSET
  Font.Color = clWindowText
  Font.Height = -11
  Font.Name = 'Tahoma'
  Font.Style = []
  OldCreateOrder = False
  Position = poScreenCenter
  PixelsPerInch = 96
  TextHeight = 13
  FormStyle = fsStayOnTop
  object label1: TLabel
    Left = 16
    Top = 16
    Width = 64
    Height = 21
    Alignment = taRightJustify
    AutoSize = False
    Caption = #1053#1072#1081#1090#1080':'
    Layout = tlCenter
  end
  object label2: TLabel
    Left = 16
    Top = 48
    Width = 72
    Height = 21
    AutoSize = False
    Caption = #1047#1072#1084#1077#1085#1080#1090#1100' '#1085#1072':'
    Layout = tlCenter
  end
  object next: TButton
    Left = 299
    Top = 16
    Width = 112
    Height = 24
    Caption = #1048#1089#1082#1072#1090#1100' >>'
    TabOrder = 5
  end
  object replace: TButton
    Left = 299
    Top = 48
    Width = 112
    Height = 24
    Anchors = [akLeft, akTop, akRight]
    Caption = #1047#1072#1084#1077#1085#1080#1090#1100
    TabOrder = 6
  end
  object replaceAll: TButton
    Left = 299
    Top = 80
    Width = 112
    Height = 24
    Anchors = [akLeft, akTop, akRight]
    Caption = #1047#1072#1084#1077#1085#1080#1090#1100' '#1074#1089#1077
    TabOrder = 7
  end
  object findText: TEdit
    Left = 88
    Top = 16
    Width = 200
    Height = 21
    Anchors = [akLeft, akTop, akRight]
    TabOrder = 0
    Alignment = taLeftJustify
    ColorOnEnter = clNone
    FontColorOnEnter = clNone
    TabOnEnter = False
    MarginLeft = 0
    MarginRight = 0
  end
  object replaceText: TEdit
    Left = 88
    Top = 48
    Width = 200
    Height = 21
    Anchors = [akLeft, akTop, akRight]
    TabOrder = 1
    Alignment = taLeftJustify
    ColorOnEnter = clNone
    FontColorOnEnter = clNone
    TabOnEnter = False
    MarginLeft = 0
    MarginRight = 0
  end
  object irreg: TCheckBox
    Left = 16
    Top = 80
    Width = 128
    Height = 24
    Caption = #1056#1077#1075#1091#1083#1103#1088#1085'. '#1074#1099#1088#1072#1078#1077#1085'.'
    TabOrder = 2
  end
  object reg: TCheckBox
    Left = 16
    Top = 104
    Width = 128
    Height = 24
    Caption = #1059#1095#1080#1090#1099#1074#1072#1090#1100' '#1088#1077#1075#1080#1089#1090#1088
    TabOrder = 3
  end
  object cycle: TCheckBox
    Left = 160
    Top = 80
    Width = 128
    Height = 24
    Caption = #1047#1072#1094#1080#1082#1083#1080#1090#1100' '#1087#1086#1080#1089#1082
    TabOrder = 4
  end
  object message: TStatusBar
    Left = 0
    Top = 136
    Width = 424
    Height = 24
    Font.Charset = DEFAULT_CHARSET
    Font.Color = clBtnText
    Font.Height = -13
    Font.Name = 'Segoe UI'
    Font.Style = []
    Panels = <>
    SimplePanel = True
    UseSystemFont = False
    ExplicitLeft = 112
    ExplicitTop = 128
    ExplicitWidth = 216
	Visible = False
  end
end
